<?php

declare(strict_types=1);

namespace Tests\Feature\Messaging;

use Illuminate\Support\Facades\DB;
use Tests\Support\DailyPassCase;

final class SmsDeliveryTest extends DailyPassCase
{
    public function test_повторная_суточная_задача_не_отправляет_вторую_квитанцию(): void
    {
        $this->optIn();
        $this->tick();
        $this->tick();
        self::assertCount(2, $this->messages);
        self::assertSame('0', $this->messages[1]['encoding']);
        self::assertSame([self::PHONE], $this->messages[1]['destinationAddresses']);
    }

    public function test_потеря_ответа_m_t_оставляет_одну_отправку_для_сверки(): void
    {
        $this->dropSms = true;
        $this->optIn();
        $this->dropSms = false;
        $this->tick();
        $this->tick();
        self::assertCount(2, $this->messages);
        self::assertIsString($this->messages[1]['message']);
        self::assertStringContainsString('operator-receipt', $this->messages[1]['message']);
        self::assertSame(1, DB::table('sms_intents')->where('state', 'unknown')->count());
    }
}
