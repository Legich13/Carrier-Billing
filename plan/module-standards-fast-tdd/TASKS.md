# Tasks

## TASK-001 · Границы поставки

```json
{
  "id": "TASK-001",
  "stage": "000",
  "title": "Границы поставки",
  "objective": "Точное дерево, документация для написания классов и две трассировки. Сидирование сохраняет историю, F1–F5 остаются planned.",
  "agentRole": "business_system",
  "executionMode": "read_only_subagent",
  "dependsOn": [],
  "ownedPaths": [],
  "createPaths": [],
  "deletePaths": [],
  "verificationMode": "inspection",
  "checks": [
    {
      "id": "CHECK-001",
      "kind": "inspection",
      "command": "Сопоставить тестовое, локальный профиль и дерево документации.",
      "expected": "Точное дерево, документация для написания классов и две трассировки. Сидирование сохраняет историю, F1–F5 остаются planned."
    }
  ],
  "skills": [
    {
      "id": "ponytail:ponytail",
      "applyAt": [
        "analysis",
        "verification"
      ],
      "purpose": "Применить навык к назначенному этапу.",
      "expectedOutcome": "Проверяемое соблюдение контракта без лишних зависимостей."
    }
  ],
  "requirementIds": [
    "REQ-001"
  ],
  "acceptanceIds": [
    "AC-001"
  ]
}
```

## TASK-002 · Архитектура

```json
{
  "id": "TASK-002",
  "stage": "000",
  "title": "Архитектура",
  "objective": "Разделить профиль и адаптер в штатном контейнере Laravel, передавать внешние секреты только service, сохранить старые локальные тома.",
  "agentRole": "architecture_codebase",
  "executionMode": "read_only_subagent",
  "dependsOn": [],
  "ownedPaths": [],
  "createPaths": [],
  "deletePaths": [],
  "verificationMode": "inspection",
  "checks": [
    {
      "id": "CHECK-002",
      "kind": "inspection",
      "command": "Сверить DI, конфигурацию Laravel и начальные данные.",
      "expected": "Разделить профиль и адаптер в штатном контейнере Laravel, передавать внешние секреты только service, сохранить старые локальные тома."
    }
  ],
  "skills": [
    {
      "id": "ponytail:ponytail",
      "applyAt": [
        "analysis",
        "verification"
      ],
      "purpose": "Применить навык к назначенному этапу.",
      "expectedOutcome": "Проверяемое соблюдение контракта без лишних зависимостей."
    }
  ],
  "requirementIds": [
    "REQ-001"
  ],
  "acceptanceIds": [
    "AC-001"
  ]
}
```

## TASK-003 · Риски реализации

```json
{
  "id": "TASK-003",
  "stage": "000",
  "title": "Риски реализации",
  "objective": "Текущая проверка пропускает DB-фасад. Нужны положительные и отрицательные образцы, PostgreSQL coverage и единый набор для двух корней.",
  "agentRole": "qa_risk",
  "executionMode": "read_only_subagent",
  "dependsOn": [],
  "ownedPaths": [],
  "createPaths": [],
  "deletePaths": [],
  "verificationMode": "inspection",
  "checks": [
    {
      "id": "CHECK-003",
      "kind": "inspection",
      "command": "Исследовать запреты и примеры автоматических проверок.",
      "expected": "Текущая проверка пропускает DB-фасад. Нужны положительные и отрицательные образцы, PostgreSQL coverage и единый набор для двух корней."
    }
  ],
  "skills": [
    {
      "id": "ponytail:ponytail",
      "applyAt": [
        "analysis",
        "verification"
      ],
      "purpose": "Применить навык к назначенному этапу.",
      "expectedOutcome": "Проверяемое соблюдение контракта без лишних зависимостей."
    }
  ],
  "requirementIds": [
    "REQ-001"
  ],
  "acceptanceIds": [
    "AC-001"
  ]
}
```

## TASK-004 · Профили, адаптер оператора и сидирование

```json
{
  "id": "TASK-004",
  "stage": "002",
  "title": "Профили, адаптер оператора и сидирование",
  "objective": "Один потребитель получает нормализованный результат разных протоколов; настройки профилей и двойной seed безопасны.",
  "agentRole": "backend_writer",
  "executionMode": "writer",
  "dependsOn": [
    "TASK-001",
    "TASK-002",
    "TASK-003"
  ],
  "ownedPaths": [
    "compose.yaml",
    "infra/php/provision.sh",
    "platform-mock/composer.json",
    "platform-mock/config/carrier.php",
    "platform-mock/config/seeding.php",
    "platform-mock/database/seeders/DatabaseSeeder.php",
    "platform-mock/tests/Feature/DatabaseSeederTest.php",
    "service/app/Billing/Contracts/CarrierConnection.php",
    "service/app/Billing/Infrastructure/Http/Assignment/HttpCarrierConnection.php",
    "service/app/Providers/CarrierServiceProvider.php",
    "service/bootstrap/providers.php",
    "service/composer.json",
    "service/config/carrier.php",
    "service/config/seeding.php",
    "service/database/seeders/DatabaseSeeder.php",
    "service/tests/Feature/CarrierConnectionTest.php",
    "service/tests/Feature/DatabaseSeederTest.php"
  ],
  "createPaths": [
    "platform-mock/config/seeding.php",
    "platform-mock/database/seeders/DatabaseSeeder.php",
    "platform-mock/tests/Feature/DatabaseSeederTest.php",
    "service/app/Billing/Contracts/CarrierConnection.php",
    "service/app/Billing/Infrastructure/Http/Assignment/HttpCarrierConnection.php",
    "service/app/Providers/CarrierServiceProvider.php",
    "service/config/seeding.php",
    "service/database/seeders/DatabaseSeeder.php",
    "service/tests/Feature/CarrierConnectionTest.php",
    "service/tests/Feature/DatabaseSeederTest.php"
  ],
  "deletePaths": [],
  "verificationMode": "tdd",
  "checks": [
    {
      "id": "CHECK-004",
      "kind": "tdd",
      "command": "make dev-test-filter app=service filter='CarrierConnectionTest|DatabaseSeederTest'",
      "expected": "Один потребитель получает нормализованный результат разных протоколов; настройки профилей и двойной seed безопасны."
    }
  ],
  "skills": [
    {
      "id": "ponytail:ponytail",
      "applyAt": [
        "red",
        "green",
        "refactor",
        "verification"
      ],
      "purpose": "Применить навык к назначенному этапу.",
      "expectedOutcome": "Проверяемое соблюдение контракта без лишних зависимостей."
    },
    {
      "id": "laravel:tdd-with-pest",
      "applyAt": [
        "red",
        "green",
        "verification"
      ],
      "purpose": "Применить навык к назначенному этапу.",
      "expectedOutcome": "Проверяемое соблюдение контракта без лишних зависимостей."
    }
  ],
  "requirementIds": [
    "REQ-001"
  ],
  "acceptanceIds": [
    "AC-001"
  ]
}
```

## TASK-005 · Общая проверка архитектуры Pest

```json
{
  "id": "TASK-005",
  "stage": "002",
  "title": "Общая проверка архитектуры Pest",
  "objective": "Одинаковые нарушения обнаружены в любом приложении, допустимые границы приняты.",
  "agentRole": "architecture_writer",
  "executionMode": "writer",
  "dependsOn": [
    "TASK-001",
    "TASK-002",
    "TASK-003"
  ],
  "ownedPaths": [
    "platform-mock/app/Http/Controllers/HealthController.php",
    "platform-mock/phpstan.neon",
    "platform-mock/phpunit.xml",
    "platform-mock/rector.php",
    "platform-mock/tests/Architecture/BoundaryTest.php",
    "service/app/Http/Controllers/HealthController.php",
    "service/phpstan.neon",
    "service/phpunit.xml",
    "service/rector.php",
    "service/tests/Architecture/BoundaryTest.php",
    "tools/architecture/ArchitectureRules.php",
    "tools/architecture/Suite.php",
    "tools/architecture/fixtures.php"
  ],
  "createPaths": [
    "platform-mock/tests/Architecture/BoundaryTest.php",
    "service/tests/Architecture/BoundaryTest.php",
    "tools/architecture/ArchitectureRules.php",
    "tools/architecture/Suite.php",
    "tools/architecture/fixtures.php"
  ],
  "deletePaths": [],
  "verificationMode": "tdd",
  "checks": [
    {
      "id": "CHECK-005",
      "kind": "tdd",
      "command": "make dev-arch-check",
      "expected": "Одинаковые нарушения обнаружены в любом приложении, допустимые границы приняты."
    }
  ],
  "skills": [
    {
      "id": "ponytail:ponytail",
      "applyAt": [
        "red",
        "green",
        "refactor",
        "verification"
      ],
      "purpose": "Применить навык к назначенному этапу.",
      "expectedOutcome": "Проверяемое соблюдение контракта без лишних зависимостей."
    },
    {
      "id": "laravel:tdd-with-pest",
      "applyAt": [
        "red",
        "green",
        "verification"
      ],
      "purpose": "Применить навык к назначенному этапу.",
      "expectedOutcome": "Проверяемое соблюдение контракта без лишних зависимостей."
    }
  ],
  "requirementIds": [
    "REQ-001"
  ],
  "acceptanceIds": [
    "AC-001"
  ]
}
```

## TASK-006 · Руководство и контракт Fumadocs

```json
{
  "id": "TASK-006",
  "stage": "002",
  "title": "Руководство и контракт Fumadocs",
  "objective": "Инженерный маршрут, ссылки и действующие инструкции проверяются из контейнера документации.",
  "agentRole": "docs_writer",
  "executionMode": "writer",
  "dependsOn": [
    "TASK-001",
    "TASK-002",
    "TASK-003"
  ],
  "ownedPaths": [
    "AGENTS.md",
    "README.md",
    "docs/COMMANDS.md",
    "docs/INFRASTRUCTURE.md",
    "docs/backend/API_CONTRACT.md",
    "docs/backend/ARCHITECTURE.md",
    "docs/backend/PHPDOC.md",
    "docs/backend/README.md",
    "docs/backend/TESTING.md",
    "docs/backend/domain-models.md",
    "docs/backend/model-business-evidence.md",
    "docs/backend/repositories.md",
    "docs/backend/seeders-and-factories.md",
    "frontend/content/docs/architecture.mdx",
    "frontend/content/docs/architecture/carrier.mdx",
    "frontend/content/docs/architecture/index.mdx",
    "frontend/content/docs/architecture/layers.mdx",
    "frontend/content/docs/architecture/meta.json",
    "frontend/content/docs/development.mdx",
    "frontend/content/docs/development/index.mdx",
    "frontend/content/docs/development/linting.mdx",
    "frontend/content/docs/development/meta.json",
    "frontend/content/docs/development/seeding.mdx",
    "frontend/content/docs/development/tdd.mdx",
    "frontend/content/docs/index.mdx",
    "frontend/scripts/check-docs.mjs",
    "platform-mock/.ai/rules/index.md",
    "platform-mock/AGENTS.md",
    "service/.ai/rules/index.md",
    "service/AGENTS.md"
  ],
  "createPaths": [
    "docs/backend/PHPDOC.md",
    "docs/backend/model-business-evidence.md",
    "docs/backend/seeders-and-factories.md",
    "frontend/content/docs/architecture/carrier.mdx",
    "frontend/content/docs/architecture/index.mdx",
    "frontend/content/docs/architecture/layers.mdx",
    "frontend/content/docs/architecture/meta.json",
    "frontend/content/docs/development/index.mdx",
    "frontend/content/docs/development/linting.mdx",
    "frontend/content/docs/development/meta.json",
    "frontend/content/docs/development/seeding.mdx",
    "frontend/content/docs/development/tdd.mdx"
  ],
  "deletePaths": [
    "frontend/content/docs/architecture.mdx",
    "frontend/content/docs/development.mdx"
  ],
  "verificationMode": "contract",
  "checks": [
    {
      "id": "CHECK-006",
      "kind": "contract",
      "command": "docker compose run --build --rm --no-deps docs-check pnpm docs:check",
      "expected": "Инженерный маршрут, ссылки и действующие инструкции проверяются из контейнера документации."
    }
  ],
  "skills": [
    {
      "id": "ponytail:ponytail",
      "applyAt": [
        "red",
        "green",
        "refactor",
        "verification"
      ],
      "purpose": "Применить навык к назначенному этапу.",
      "expectedOutcome": "Проверяемое соблюдение контракта без лишних зависимостей."
    }
  ],
  "requirementIds": [
    "REQ-001"
  ],
  "acceptanceIds": [
    "AC-001"
  ]
}
```

## TASK-007 · Модульное дерево и инструменты разработчика

```json
{
  "id": "TASK-007",
  "stage": "002",
  "title": "Модульное дерево и инструменты разработчика",
  "objective": "Оба дерева соответствуют шаблону и Make предоставляет текущую версию исходников для тестирования.",
  "agentRole": "orchestrator",
  "executionMode": "orchestrator",
  "dependsOn": [
    "TASK-001",
    "TASK-002",
    "TASK-003"
  ],
  "ownedPaths": [
    "Makefile",
    "infra/php/Dockerfile",
    "infra/smoke.sh",
    "platform-mock/app/Billing/Actions/.gitkeep",
    "platform-mock/app/Billing/Contracts/.gitkeep",
    "platform-mock/app/Billing/DTO/.gitkeep",
    "platform-mock/app/Billing/Infrastructure/Http/.gitkeep",
    "platform-mock/app/Billing/Infrastructure/Persistence/.gitkeep",
    "platform-mock/app/Billing/Services/.gitkeep",
    "platform-mock/app/Http/Controllers/Api/Billing/.gitkeep",
    "platform-mock/app/Http/Controllers/Api/Messaging/.gitkeep",
    "platform-mock/app/Http/Controllers/Api/Subscriptions/.gitkeep",
    "platform-mock/app/Http/Requests/Api/Billing/.gitkeep",
    "platform-mock/app/Http/Requests/Api/Messaging/.gitkeep",
    "platform-mock/app/Http/Requests/Api/Subscriptions/.gitkeep",
    "platform-mock/app/Http/Resources/Billing/.gitkeep",
    "platform-mock/app/Http/Resources/Messaging/.gitkeep",
    "platform-mock/app/Http/Resources/Subscriptions/.gitkeep",
    "platform-mock/app/Jobs/Billing/.gitkeep",
    "platform-mock/app/Jobs/Messaging/.gitkeep",
    "platform-mock/app/Jobs/Subscriptions/.gitkeep",
    "platform-mock/app/Messaging/Actions/.gitkeep",
    "platform-mock/app/Messaging/Contracts/.gitkeep",
    "platform-mock/app/Messaging/DTO/.gitkeep",
    "platform-mock/app/Messaging/Infrastructure/Http/.gitkeep",
    "platform-mock/app/Messaging/Infrastructure/Persistence/.gitkeep",
    "platform-mock/app/Messaging/Services/.gitkeep",
    "platform-mock/app/Models/.gitkeep",
    "platform-mock/app/Subscriptions/Actions/.gitkeep",
    "platform-mock/app/Subscriptions/Contracts/.gitkeep",
    "platform-mock/app/Subscriptions/DTO/.gitkeep",
    "platform-mock/app/Subscriptions/Infrastructure/Http/.gitkeep",
    "platform-mock/app/Subscriptions/Infrastructure/Persistence/.gitkeep",
    "platform-mock/app/Subscriptions/Services/.gitkeep",
    "platform-mock/database/factories/.gitkeep",
    "scripts/check-module-layout.php",
    "service/app/Billing/Actions/.gitkeep",
    "service/app/Billing/DTO/.gitkeep",
    "service/app/Billing/Infrastructure/Persistence/.gitkeep",
    "service/app/Billing/Services/.gitkeep",
    "service/app/Http/Controllers/Api/Billing/.gitkeep",
    "service/app/Http/Controllers/Api/Messaging/.gitkeep",
    "service/app/Http/Controllers/Api/Subscriptions/.gitkeep",
    "service/app/Http/Requests/Api/Billing/.gitkeep",
    "service/app/Http/Requests/Api/Messaging/.gitkeep",
    "service/app/Http/Requests/Api/Subscriptions/.gitkeep",
    "service/app/Http/Resources/Billing/.gitkeep",
    "service/app/Http/Resources/Messaging/.gitkeep",
    "service/app/Http/Resources/Subscriptions/.gitkeep",
    "service/app/Jobs/Billing/.gitkeep",
    "service/app/Jobs/Messaging/.gitkeep",
    "service/app/Jobs/Subscriptions/.gitkeep",
    "service/app/Messaging/Actions/.gitkeep",
    "service/app/Messaging/Contracts/.gitkeep",
    "service/app/Messaging/DTO/.gitkeep",
    "service/app/Messaging/Infrastructure/Http/.gitkeep",
    "service/app/Messaging/Infrastructure/Persistence/.gitkeep",
    "service/app/Messaging/Services/.gitkeep",
    "service/app/Models/.gitkeep",
    "service/app/Subscriptions/Actions/.gitkeep",
    "service/app/Subscriptions/Contracts/.gitkeep",
    "service/app/Subscriptions/DTO/.gitkeep",
    "service/app/Subscriptions/Infrastructure/Http/.gitkeep",
    "service/app/Subscriptions/Infrastructure/Persistence/.gitkeep",
    "service/app/Subscriptions/Services/.gitkeep",
    "service/database/factories/.gitkeep"
  ],
  "createPaths": [
    "platform-mock/app/Billing/Actions/.gitkeep",
    "platform-mock/app/Billing/Contracts/.gitkeep",
    "platform-mock/app/Billing/DTO/.gitkeep",
    "platform-mock/app/Billing/Infrastructure/Http/.gitkeep",
    "platform-mock/app/Billing/Infrastructure/Persistence/.gitkeep",
    "platform-mock/app/Billing/Services/.gitkeep",
    "platform-mock/app/Http/Controllers/Api/Billing/.gitkeep",
    "platform-mock/app/Http/Controllers/Api/Messaging/.gitkeep",
    "platform-mock/app/Http/Controllers/Api/Subscriptions/.gitkeep",
    "platform-mock/app/Http/Requests/Api/Billing/.gitkeep",
    "platform-mock/app/Http/Requests/Api/Messaging/.gitkeep",
    "platform-mock/app/Http/Requests/Api/Subscriptions/.gitkeep",
    "platform-mock/app/Http/Resources/Billing/.gitkeep",
    "platform-mock/app/Http/Resources/Messaging/.gitkeep",
    "platform-mock/app/Http/Resources/Subscriptions/.gitkeep",
    "platform-mock/app/Jobs/Billing/.gitkeep",
    "platform-mock/app/Jobs/Messaging/.gitkeep",
    "platform-mock/app/Jobs/Subscriptions/.gitkeep",
    "platform-mock/app/Messaging/Actions/.gitkeep",
    "platform-mock/app/Messaging/Contracts/.gitkeep",
    "platform-mock/app/Messaging/DTO/.gitkeep",
    "platform-mock/app/Messaging/Infrastructure/Http/.gitkeep",
    "platform-mock/app/Messaging/Infrastructure/Persistence/.gitkeep",
    "platform-mock/app/Messaging/Services/.gitkeep",
    "platform-mock/app/Models/.gitkeep",
    "platform-mock/app/Subscriptions/Actions/.gitkeep",
    "platform-mock/app/Subscriptions/Contracts/.gitkeep",
    "platform-mock/app/Subscriptions/DTO/.gitkeep",
    "platform-mock/app/Subscriptions/Infrastructure/Http/.gitkeep",
    "platform-mock/app/Subscriptions/Infrastructure/Persistence/.gitkeep",
    "platform-mock/app/Subscriptions/Services/.gitkeep",
    "platform-mock/database/factories/.gitkeep",
    "scripts/check-module-layout.php",
    "service/app/Billing/Actions/.gitkeep",
    "service/app/Billing/DTO/.gitkeep",
    "service/app/Billing/Infrastructure/Persistence/.gitkeep",
    "service/app/Billing/Services/.gitkeep",
    "service/app/Http/Controllers/Api/Billing/.gitkeep",
    "service/app/Http/Controllers/Api/Messaging/.gitkeep",
    "service/app/Http/Controllers/Api/Subscriptions/.gitkeep",
    "service/app/Http/Requests/Api/Billing/.gitkeep",
    "service/app/Http/Requests/Api/Messaging/.gitkeep",
    "service/app/Http/Requests/Api/Subscriptions/.gitkeep",
    "service/app/Http/Resources/Billing/.gitkeep",
    "service/app/Http/Resources/Messaging/.gitkeep",
    "service/app/Http/Resources/Subscriptions/.gitkeep",
    "service/app/Jobs/Billing/.gitkeep",
    "service/app/Jobs/Messaging/.gitkeep",
    "service/app/Jobs/Subscriptions/.gitkeep",
    "service/app/Messaging/Actions/.gitkeep",
    "service/app/Messaging/Contracts/.gitkeep",
    "service/app/Messaging/DTO/.gitkeep",
    "service/app/Messaging/Infrastructure/Http/.gitkeep",
    "service/app/Messaging/Infrastructure/Persistence/.gitkeep",
    "service/app/Messaging/Services/.gitkeep",
    "service/app/Models/.gitkeep",
    "service/app/Subscriptions/Actions/.gitkeep",
    "service/app/Subscriptions/Contracts/.gitkeep",
    "service/app/Subscriptions/DTO/.gitkeep",
    "service/app/Subscriptions/Infrastructure/Http/.gitkeep",
    "service/app/Subscriptions/Infrastructure/Persistence/.gitkeep",
    "service/app/Subscriptions/Services/.gitkeep",
    "service/database/factories/.gitkeep"
  ],
  "deletePaths": [],
  "verificationMode": "tdd",
  "checks": [
    {
      "id": "CHECK-007",
      "kind": "tdd",
      "command": "php scripts/check-module-layout.php",
      "expected": "Оба дерева соответствуют шаблону и Make предоставляет текущую версию исходников для тестирования."
    }
  ],
  "skills": [
    {
      "id": "ponytail:ponytail",
      "applyAt": [
        "red",
        "green",
        "refactor",
        "verification"
      ],
      "purpose": "Применить навык к назначенному этапу.",
      "expectedOutcome": "Проверяемое соблюдение контракта без лишних зависимостей."
    }
  ],
  "requirementIds": [
    "REQ-001"
  ],
  "acceptanceIds": [
    "AC-001"
  ]
}
```
