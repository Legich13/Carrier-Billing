<?php

declare(strict_types=1);

use App\Billing\Contracts\CarrierConnection;
use App\Jobs\Billing\ChargeSubscriberForDay;
use App\Models\Subscriber;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Factory;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;

uses(RefreshDatabase::class);

beforeEach(function (): void {
    config([
        'carrier.driver' => 'mock',
        'carrier.adapter' => 'assignment',
        'carrier.mock.base_url' => 'http://gateway:8081',
        'carrier.mock.application_id' => 'fixture-mock',
        'carrier.mock.password' => 'fixture-mock-password',
        'carrier.operator.base_url' => 'https://carrier.invalid/api/',
        'carrier.operator.application_id' => 'fixture-operator',
        'carrier.operator.password' => 'fixture-operator-password',
    ]);
    Http::preventStrayRequests();
});

test('проверяет готовность выбранного адресата через контейнер приложения', function (string $driver, string $address): void {
    expect(app()->bound(CarrierConnection::class))->toBeTrue();
    config(['carrier.driver' => $driver]);
    Http::fake([$address.'/up' => Http::response(['status' => 'ok'])]);

    expect(app(CarrierConnection::class)->probe())->toBeTrue();
    Http::assertSent(fn (Request $request): bool => $request->method() === 'GET'
        && $request->url() === $address.'/up'
        && $request->body() === ''
        && ! $request->hasHeader('Authorization'));
})->with([
    'локальный оператор' => ['mock', 'http://gateway:8081'],
    'внешний оператор' => ['operator', 'https://carrier.invalid/api'],
]);

test('отклоняет ошибочную конфигурацию до первого запроса', function (string $field, ?string $value): void {
    expect(app()->bound(CarrierConnection::class))->toBeTrue();
    Http::fake();
    config(['carrier.driver' => 'operator']);
    config([$field => $value]);

    expect(fn (): bool => app(CarrierConnection::class)->probe())->toThrow(InvalidArgumentException::class);
    Http::assertNothingSent();
})->with([
    'неизвестный профиль' => ['carrier.driver', 'missing'],
    'неизвестный адаптер' => ['carrier.adapter', 'missing'],
    'пустой адрес' => ['carrier.operator.base_url', null],
    'незащищённое соединение с оператором' => ['carrier.operator.base_url', 'http://carrier.invalid'],
    'пустой идентификатор' => ['carrier.operator.application_id', ''],
    'отсутствующий пароль' => ['carrier.operator.password', null],
]);

test('различает подтверждение доступности и ошибки шлюза', function (): void {
    expect(app()->bound(CarrierConnection::class))->toBeTrue();
    Http::fake(['*' => Http::sequence()->push(['status' => 'error'])->pushStatus(503)]);

    $connection = app(CarrierConnection::class);
    expect($connection->probe())->toBeFalse()
        ->and($connection->probe())->toBeFalse();
});

test('тот же потребитель через DI проверяет поставщика с другим форматом ответа', function (): void {
    expect(app()->bound(CarrierConnection::class))->toBeTrue();
    $consumer = static fn (CarrierConnection $connection): bool => $connection->probe();
    Http::fake([
        'http://gateway:8081/up' => Http::response(['status' => 'ok']),
        'http://gateway:8081/v2/ping' => Http::response(['carrier' => ['available' => true]]),
    ]);
    expect(app()->call($consumer))->toBeTrue();

    $secondAdapter = new readonly class(app(Factory::class), '') implements CarrierConnection
    {
        public function __construct(private Factory $http, private string $baseUrl) {}

        public function probe(): bool
        {
            return $this->http->get($this->baseUrl.'/v2/ping')->json('carrier.available') === true;
        }
    };
    config(['carrier.adapter' => 'second', 'carrier.adapters.second' => $secondAdapter::class]);

    expect(app()->call($consumer))->toBeTrue();
    Http::assertSentInOrder([
        fn (Request $request): bool => $request->method() === 'GET' && $request->url() === 'http://gateway:8081/up',
        fn (Request $request): bool => $request->method() === 'GET' && $request->url() === 'http://gateway:8081/v2/ping',
    ]);

    app()->instance(CarrierConnection::class, new class implements CarrierConnection
    {
        public function probe(): bool
        {
            return false;
        }
    });
    expect(app()->call($consumer))->toBeFalse();
    Http::assertSentCount(2);
});

test('переключение профиля останавливает ранее поставленную демонстрационную оплату', function (): void {
    expect(Schema::hasTable('subscribers'))->toBeTrue();
    $subscriber = Subscriber::factory()->createOne(['profile' => 'mock', 'is_demo' => true, 'status' => 'ACTIVE']);
    $job = new ChargeSubscriberForDay($subscriber->id, now('UTC')->toDateString(), 'mock');
    config(['carrier.driver' => 'operator']);
    Http::fake();
    app()->call([$job, 'handle']);
    Http::assertNothingSent();
});
