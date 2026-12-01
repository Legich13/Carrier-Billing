<?php

declare(strict_types=1);

namespace Tests\Feature\Subscriptions;

use Tests\Support\DailyPassCase;

final class OptInTest extends DailyPassCase
{
    public function test_повторный_запрос_подключает_и_приветствует_один_раз(): void
    {
        $this->postJson('/subscriptions/opt-in', ['msisdn' => '123456'])->assertUnprocessable();
        $this->optIn();
        $this->optIn();
        self::assertSame(['1'], $this->actions);
        self::assertCount(1, $this->messages);
        self::assertSame([self::PHONE], $this->messages[0]['destinationAddresses']);
    }

    public function test_одновременное_подключение_двух_запросов_создаёт_одно_согласие(): void
    {
        $this->interleave('/subscription/send.1', fn () => $this->optIn(), fn () => $this->optIn());
        self::assertSame(['/subscription/send.1', '/sms/send'], $this->wire());
    }

    public function test_новое_явное_согласие_после_подтверждённого_отказа_разрешено(): void
    {
        $this->subscriptionReply = 'refused';
        $this->postJson('/subscriptions/opt-in', ['msisdn' => self::PHONE])->assertServiceUnavailable();
        $this->subscriptionReply = null;
        $this->optIn();
        $this->stop();
        $this->optIn();
        self::assertSame(['1', '1', '0', '1'], $this->actions);
    }

    public function test_поля_из_query_не_подменяют_обязательное_тело_json(): void
    {
        $this->postJson('/subscriptions/opt-in?msisdn=tel%3A19995550101', [])->assertUnprocessable();
        self::assertSame([], $this->actions);
    }
}
