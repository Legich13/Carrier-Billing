<?php

declare(strict_types=1);

namespace Tests\Feature\Subscriptions;

use Illuminate\Support\Facades\DB;
use Tests\Support\DailyPassCase;

final class ShowSubscriberStatusTest extends DailyPassCase
{
    public function test_статус_читается_без_обращения_к_оператору(): void
    {
        $this->postJson('/subscriptions/status', ['subscriberId' => ''])->assertUnprocessable();
        $this->postJson('/subscriptions/status', ['subscriberId' => 'unknown-alias'])->assertNotFound();
        $this->optIn();
        $this->postJson('/subscriptions/status', ['subscriberId' => self::PHONE])->assertOk()
            ->assertExactJson(['subscriberId' => self::PHONE, 'status' => 'ACTIVE']);
        self::assertSame(['1'], $this->actions);
        self::assertSame([], $this->debits);
        self::assertCount(1, $this->messages);
    }

    public function test_open_ap_i_публикует_возможную_неопределённость_и_отказы_по_профилю(): void
    {
        $doc = $this->getJson('/api/docs/openapi.json')->assertOk();
        $doc->assertJsonPath('paths./subscriptions/opt-in.post.operationId', 'service.optIn')
            ->assertJsonStructure(['paths' => [
                '/subscriptions/opt-in' => ['post' => ['responses' => ['200', '409', '422', '503']]],
                '/subscriptions/status' => ['post' => ['responses' => ['200', '404', '409', '422']]],
                '/callbacks/subscription' => ['post' => ['responses' => ['200', '403', '409', '422']]],
                '/callbacks/sms' => ['post' => ['responses' => ['200', '403', '409', '422', '503']]],
            ]]);
    }

    public function test_ошибки_jso_n_возвращаются_без_заголовка_accept(): void
    {
        $response = $this->call('POST', '/subscriptions/status', [], [], [], ['CONTENT_TYPE' => 'application/json'], '{}');
        $response->assertUnprocessable()->assertHeader('Content-Type', 'application/json');
    }

    public function test_первое_чтение_демозаписи_не_привязывает_и_не_меняет_область(): void
    {
        config(['seeding.demo_enabled' => true]);
        $this->seed();
        $address = 'tel:1000000000';
        $row = DB::table('subscribers')->where('address', $address);
        $before = $row->first();
        self::assertNotNull($before);
        $this->postJson('/subscriptions/status', ['subscriberId' => $address])->assertOk()->assertExactJson(['subscriberId' => $address, 'status' => 'INACTIVE']);
        self::assertEquals($before, $row->first());
        $row->update(['account_scope' => str_repeat('f', 64)]);
        $this->postJson('/subscriptions/status', ['subscriberId' => $address])->assertConflict();
        self::assertSame([], $this->actions);
        self::assertSame([], $this->debits);
        self::assertSame([], $this->messages);
    }
}
