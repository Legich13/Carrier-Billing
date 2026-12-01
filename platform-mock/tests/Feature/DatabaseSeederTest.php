<?php

declare(strict_types=1);

use Illuminate\Database\Seeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Schema;

use function Pest\Laravel\assertDatabaseCount;
use function Pest\Laravel\assertDatabaseHas;

uses(RefreshDatabase::class);

test('дважды заполняет только собственную БД и сохраняет существующую запись', function (): void {
    Http::fake();
    Queue::fake();
    DB::table('failed_jobs')->insert([
        'uuid' => 'd18155b2-318c-4523-9369-1a0d6552abd2',
        'connection' => 'redis', 'queue' => 'seed-check', 'payload' => '{}', 'exception' => 'fixture',
    ]);

    expect(Artisan::call('db:seed', ['--force' => true]))->toBe(0);
    expect(Artisan::call('db:seed', ['--force' => true]))->toBe(0);

    assertDatabaseCount('failed_jobs', 1);
    assertDatabaseHas('failed_jobs', ['queue' => 'seed-check', 'exception' => 'fixture']);
    Http::assertNothingSent();
    Queue::assertNothingPushed();
});

test('вызывает обязательные и демонстрационные сидеры в своих окружениях', function (string $environment, string $driver, ?bool $demo, bool $expectedDemo): void {
    $requiredSeeder = new class extends Seeder
    {
        public int $calls = 0;

        public function run(): void
        {
            $this->calls++;
        }
    };
    $demoSeeder = new class extends Seeder
    {
        public int $calls = 0;

        public function run(): void
        {
            $this->calls++;
        }
    };
    app()->instance($requiredSeeder::class, $requiredSeeder);
    app()->instance($demoSeeder::class, $demoSeeder);
    config([
        'app.env' => $environment, 'carrier.driver' => $driver, 'seeding.demo_enabled' => $demo,
        'seeding.required' => [$requiredSeeder::class], 'seeding.demo' => [$demoSeeder::class],
    ]);

    expect(Artisan::call('db:seed', ['--force' => true]))->toBe(0);
    expect($requiredSeeder->calls)->toBe(1)
        ->and($demoSeeder->calls)->toBe($expectedDemo ? 1 : 0);
})->with([
    'локальный запуск' => ['local', 'mock', null, true],
    'явное выключение' => ['local', 'mock', false, false],
    'тестовый запуск' => ['testing', 'mock', null, false],
    'тестовый демонабор' => ['testing', 'mock', true, true],
    'реальный оператор' => ['local', 'operator', true, false],
    'продакшен' => ['production', 'mock', true, false],
]);

test('повторная инициализация сохраняет установленный код и историю дебетов', function (): void {
    Http::fake();
    Queue::fake();
    expect(Artisan::call('db:seed', ['--force' => true]))->toBe(0);
    $hasDefault = Schema::hasTable('mock_debit_settings')
        && DB::table('mock_debit_settings')->where('status_code', 'S1000')->exists();
    expect($hasDefault)->toBeTrue('Обязательная начальная настройка оператора должна разрешать оплату');
    expect(Artisan::call('mock:debit-code', ['code' => 'E1326']))->toBe(0);
    Pest\Laravel\postJson('/caas/direct/debit', [
        'applicationId' => Config::string('carrier.application_id'),
        'password' => Config::string('carrier.password'), 'subscriberId' => 'seed-check-alias',
        'externalTrxId' => 'seed-check', 'amount' => '5.00', 'currency' => 'XTS', 'paymentInstrumentName' => 'Mobile Account',
    ])->assertOk()->assertJsonPath('statusCode', 'E1326');
    expect(Artisan::call('db:seed', ['--force' => true]))->toBe(0);
    assertDatabaseCount('mock_debit_settings', 1);
    assertDatabaseHas('mock_debit_settings', ['status_code' => 'E1326']);
    assertDatabaseHas('mock_debits', ['external_trx_id' => 'seed-check', 'status_code' => 'E1326']);
    Http::assertNothingSent();
    Queue::assertNothingPushed();
});
