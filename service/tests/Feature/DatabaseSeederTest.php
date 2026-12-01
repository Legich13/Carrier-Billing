<?php

declare(strict_types=1);

use Illuminate\Database\Seeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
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

test('сидирование сохраняет отключённого демонстрационного адресата и не создаёт платежи', function (): void {
    config(['app.env' => 'local', 'carrier.driver' => 'mock', 'seeding.demo_enabled' => true]);
    Http::fake();
    Queue::fake();
    expect(Artisan::call('db:seed', ['--force' => true]))->toBe(0);
    expect(Schema::hasTable('subscribers'))->toBeTrue();
    $subscriber = DB::table('subscribers')->where('is_demo', true)->first();
    expect($subscriber)->not->toBeNull();
    if ($subscriber === null) {
        throw new RuntimeException('Не найден тестовый подписчик');
    }
    DB::table('subscribers')->where('id', $subscriber->id)->update(['status' => 'INACTIVE']);
    Artisan::call('db:seed', ['--force' => true]);
    assertDatabaseCount('daily_debits', 0);
    assertDatabaseHas('subscribers', ['id' => $subscriber->id, 'status' => 'INACTIVE']);
    Http::assertNothingSent();
    Queue::assertNothingPushed();
});
