<?php

declare(strict_types=1);

// Код образцов разбирает PHP-Parser. В приложениях эти классы не загружаются.
$healthProbe = static fn (string $code, ?string $diagnostic = null): array => [
    'App\\Http\\Controllers',
    'use Illuminate\\Support\\Facades\\DB as Database;
     use Illuminate\\Support\\Facades\\Redis as CacheStore;
     /** Проверяет доступ приложения к хранилищам. */
     final class HealthController {
         /** Проверяет готовность хранилища. */
         public function __invoke() { '.$code.' }
     }',
    $diagnostic,
];

return [
    'запрос SQL через псевдоним из контроллера' => [
        'App\\Http\\Controllers\\Api\\Billing',
        'use Illuminate\\Support\\Facades\\DB as Store;
         final class DebitController { public function __invoke() { return Store::table("debits"); } }',
        'persistence',
    ],
    'блокировка из контроллера без импорта модели' => [
        'App\\Http\\Controllers\\Api\\Billing',
        'final class LockDebitController { public function __invoke($query) { return $query->lockForUpdate()->first(); } }',
        'persistence',
    ],
    'обращение к модели из DTO' => [
        'App\\Billing\\DTO',
        'use App\\Models\\Debit as Record;
         final readonly class DebitDTO { public function __construct(public Record $record) {} }',
        'persistence',
    ],
    'конкретный HTTP-адаптер в Action' => [
        'App\\Billing\\Actions',
        'use App\\Billing\\Infrastructure\\Http\\HttpGateway;
         final class ChargeAction { public function __construct(private HttpGateway $gateway) {} }',
        'адаптер',
    ],
    'выбор профиля в бизнес-коде' => [
        'App\\Billing\\Services',
        'final class LookupService { public function run() { return config("carrier.driver"); } }',
        'профиль',
    ],
    'прямой вызов репозитория контроллером' => [
        'App\\Http\\Controllers\\Api\\Billing',
        'use App\\Billing\\Contracts\\DebitRepository;
         final class LookupController { public function __construct(private DebitRepository $debits) {} }',
        'репозиторий',
    ],
    'публичный метод контракта без документации' => [
        'App\\Billing\\Contracts',
        '/** Возвращает намерение списать суточную плату. */
         interface DebitRepository { public function lockForSubscriber(int $id): void; }',
        'lockForSubscriber(): PHPDoc',
    ],
    'локальный репозиторий чтения в Service' => [
        'App\\Subscriptions\\Services',
        'use App\\Subscriptions\\Infrastructure\\Persistence\\SubscriberStatusRepository;
         /** Читает состояние подписки. */
         final class StatusService {
             public function __construct(private SubscriberStatusRepository $subscriptions) {}
         }',
        null,
    ],
    'транзакция в Action' => [
        'App\\Billing\\Actions',
        'use Illuminate\\Support\\Facades\\DB;
         /** Фиксирует намерение списать суточную плату. */
         final class ChargeAction {
             /** Резервирует запись на расчётный день. */
             public function execute(): void { DB::transaction(fn () => null); }
         }',
        null,
    ],
    'блокировка в persistence' => [
        'App\\Billing\\Infrastructure\\Persistence',
        'use Illuminate\\Support\\Facades\\DB;
         /** Загружает намерение под блокировкой. */
         final class DebitRepository {
             /** Читает запись в транзакции вызывающего кода. */
             public function locked() { return DB::table("debits")->lockForUpdate()->first(); }
         }',
        null,
    ],
    'диагностика наличия таблицы миграций' => $healthProbe('return Database::table("migrations")->exists();'),
    'диагностика соединения с PostgreSQL и Redis' => $healthProbe(
        'Database::table("migrations")->limit(1)->value("id"); CacheStore::connection()->command("ping");',
    ),
    'чтение предметной таблицы в HealthController' => $healthProbe('return Database::table("daily_debits")->count();', '[ARCH-BE-002]'),
    'изменение таблицы миграций в HealthController' => $healthProbe('Database::table("migrations")->delete();', '[ARCH-BE-002]'),
    'передача билдера миграций из HealthController' => $healthProbe('return Database::table("migrations");', '[ARCH-BE-002]'),
    'посторонняя команда Redis в HealthController' => $healthProbe('CacheStore::connection()->command("get", ["key"]);', '[ARCH-BE-002]'),
    'чтение профиля оператора в HealthController' => $healthProbe('return config("carrier.driver");', '[ARCH-DI-001]'),
];
