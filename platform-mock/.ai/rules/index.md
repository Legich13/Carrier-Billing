# Индекс правил platform-mock

Пути ниже считаются от каталога `platform-mock/`. Для любого PHP-файла действуют [AGENTS.md приложения](../../AGENTS.md), [корневые инструкции](../../../AGENTS.md) и [архитектурная конституция](../../../ARCHITECTURE.md).

| Какие файлы затрагивает задача | Что прочитать и применить |
| --- | --- |
| `app/{Subscriptions,Billing,Messaging}/{Actions,Services,Contracts,DTO}/**` | [Слои, транзакция, форма DTO и рабочие примеры](../../../docs/backend/ARCHITECTURE.md), [образцы PHPDoc](../../../docs/backend/PHPDOC.md) |
| `app/*/Infrastructure/Persistence/**` | [Репозитории, владельцы запросов и блокировок](../../../docs/backend/repositories.md) |
| `config/carrier.php`, `app/*/Infrastructure/Http/**`, `app/Providers/**`, `bootstrap/providers.php` | [DI, адаптеры и направления запросов](../../../docs/backend/API_CONTRACT.md), [профили и кеш конфигурации](../../../docs/INFRASTRUCTURE.md) |
| `app/Http/**`, `routes/api.php` | [Контракт HTTP](../../../docs/backend/API_CONTRACT.md), [проверка через Laravel и Scramble](../../../docs/backend/TESTING.md) |
| `app/Models/**`, `database/migrations/**` | [Бизнес-смысл и правила моделей](../../../docs/backend/domain-models.md), [реестр](../../../docs/backend/model-business-evidence.md) |
| `database/factories/**`, `database/seeders/**`, `config/seeding.php` | [Допуск демонабора, зависимости, тест повторного сидирования](../../../docs/backend/seeders-and-factories.md) |
| `app/Jobs/**`, `tests/**`, `phpstan.neon`, `rector.php`, `pint.json` | [Тестовые уровни и линтинг](../../../docs/backend/TESTING.md), [команды](../../../docs/COMMANDS.md) |
