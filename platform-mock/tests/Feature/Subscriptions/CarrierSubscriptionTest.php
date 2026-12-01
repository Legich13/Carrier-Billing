<?php

declare(strict_types=1);

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Http;

use function Pest\Laravel\postJson;

uses(RefreshDatabase::class);

test('регистрация и отключение сохраняют непрозрачный идентификатор оператора', function (): void {
    $fields = ['applicationId' => Config::string('carrier.application_id'), 'password' => Config::string('carrier.password'),
        'version' => '1.0', 'subscriberId' => 'masked-subscriber'];
    foreach (['REGISTERED', 'UNREGISTERED'] as $status) {
        postJson('/subscription/send', [...$fields, 'action' => $status === 'REGISTERED' ? '1' : '0'])->assertOk()
            ->assertJsonPath('subscriptionStatus', $status)->assertJsonPath('statusCode', 'S1000')->assertJsonStructure(['version', 'requestId', 'statusDetail']);
        expect(Artisan::call('mock:journal', ['subscriberId' => $fields['subscriberId']]))->toBe(0);
        expect(json_decode(Artisan::output(), true, flags: JSON_THROW_ON_ERROR))->toMatchArray(['subscriptionStatus' => $status]);
    }
    postJson('/subscription/send', [...$fields, 'action' => '99'])->assertUnprocessable();
});

test('мок повторно доставляет идентичный callback по контракту без пароля', function (): void {
    $time = '2026-12-01T04:05:06Z';
    Http::fake([Config::string('carrier.callback_base_url').'/callbacks/subscription' => Http::response(['statusCode' => 'S1000', 'statusDetail' => 'Success'])]);
    foreach ([1, 2] as $delivery) {
        expect(Artisan::call('mock:notify', ['subscriberId' => 'masked-subscriber', 'status' => 'REGISTERED', 'timeStamp' => $time]))->toBe(0);
    }
    Http::assertSentCount(2);
    Http::assertSent(static fn (Request $r): bool => $r->method() === 'POST'
        && $r->data() === ['applicationId' => Config::string('carrier.application_id'), 'subscriberId' => 'masked-subscriber', 'frequency' => 'Daily',
            'status' => 'REGISTERED', 'version' => '1.0', 'timeStamp' => $time]);
});

test('псевдоним оператора передаётся дословно и не содержит управляющих байтов', function (): void {
    $id = ' tel:opaque/masked ';
    $request = ['applicationId' => Config::string('carrier.application_id'), 'password' => Config::string('carrier.password'),
        'version' => '1.0', 'action' => '1', 'subscriberId' => $id];
    postJson('/subscription/send', $request)->assertOk()->assertJsonPath('subscriptionStatus', 'REGISTERED');
    Pest\Laravel\assertDatabaseHas('mock_subscriptions', ['subscriber_id' => $id]);
    postJson('/subscription/send', [...$request, 'subscriberId' => "alias\ncut"])->assertUnprocessable();
});
