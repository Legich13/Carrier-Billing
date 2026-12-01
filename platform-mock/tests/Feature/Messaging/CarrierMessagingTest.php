<?php

declare(strict_types=1);

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Http;

use function Pest\Laravel\postJson;

uses(RefreshDatabase::class);

test('оператор сохраняет приветствие каждому из переданных адресатов', function (): void {
    $fields = ['applicationId' => Config::string('carrier.application_id'), 'password' => Config::string('carrier.password'),
        'message' => 'Receipt: synthetic', 'destinationAddresses' => ['alias-one', 'alias-two'],
        'version' => '1.0', 'sourceAddress' => 'DailyPass', 'encoding' => '0'];
    postJson('/sms/send', $fields)->assertOk()->assertJsonPath('statusCode', 'S1000');
    foreach ($fields['destinationAddresses'] as $destination) {
        expect(Artisan::call('mock:journal', ['subscriberId' => $destination]))->toBe(0);
        expect(json_decode(Artisan::output(), true, flags: JSON_THROW_ON_ERROR))->toMatchArray(['sms' => ['Receipt: synthetic']]);
    }
    postJson('/sms/send', [...$fields, 'destinationAddresses' => []])->assertUnprocessable();
});

test('мок отправляет MO с sourceAddress и проверяет подтверждение', function (): void {
    Http::fake([Config::string('carrier.callback_base_url').'/callbacks/sms' => Http::response(['statusCode' => 'S1000', 'statusDetail' => 'Success'])]);
    expect(Artisan::call('mock:mo', ['sourceAddress' => 'alias-one', 'message' => 'STOP']))->toBe(0);
    Http::assertSent(static fn (Request $r): bool => $r->method() === 'POST'
        && $r->data() === ['applicationId' => Config::string('carrier.application_id'), 'sourceAddress' => 'alias-one', 'message' => 'STOP', 'encoding' => '0', 'version' => '1.0']);
});

test('не записывает некорректный адресат и нулевой байт в MT', function (): void {
    $request = ['applicationId' => Config::string('carrier.application_id'), 'password' => Config::string('carrier.password'),
        'message' => 'receipt', 'destinationAddresses' => ['alias'], 'version' => '1.0', 'sourceAddress' => 'shortcode', 'encoding' => '0'];
    postJson('/sms/send', [...$request, 'destinationAddresses' => ["alias\ncut"]])->assertUnprocessable();
    postJson('/sms/send', [...$request, 'message' => "text\0cut"])->assertUnprocessable();
    Pest\Laravel\assertDatabaseCount('mock_sms', 0);
});
