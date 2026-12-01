# Tasks

## TASK-001 · Границы поставки

```json
{
  "id": "TASK-001",
  "stage": "000",
  "title": "Границы поставки",
  "objective": "Сформулирована воспроизводимая поставка из двух приложений.",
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
      "command": "Сверить точку входа, границы каркаса и критерии задания.",
      "expected": "Сформулирована воспроизводимая поставка из двух приложений."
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

## TASK-002 · Границы архитектуры

```json
{
  "id": "TASK-002",
  "stage": "000",
  "title": "Границы архитектуры",
  "objective": "Инварианты слоя и инструменты планирования согласованы.",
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
      "command": "Сверить нормы Jobgram и способ загрузки plan_mode с нуля.",
      "expected": "Инварианты слоя и инструменты планирования согласованы."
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

## TASK-003 · Риски приёмки

```json
{
  "id": "TASK-003",
  "stage": "000",
  "title": "Риски приёмки",
  "objective": "Изоляция, маршруты и плановые сценарии проверяемы.",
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
      "command": "Сверить наблюдаемые критерии старта и полноты Fumadocs.",
      "expected": "Изоляция, маршруты и плановые сценарии проверяемы."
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

## TASK-004 · Каркасы Laravel и правила

```json
{
  "id": "TASK-004",
  "stage": "002",
  "title": "Каркасы Laravel и правила",
  "objective": "RED при отсутствии каркаса, GREEN и QA при готовности приложений, БД и Redis.",
  "agentRole": "backend_writer",
  "executionMode": "writer",
  "dependsOn": [
    "TASK-001",
    "TASK-002",
    "TASK-003"
  ],
  "ownedPaths": [
    ".codex/config.toml",
    ".githooks/pre-commit",
    ".gitignore",
    "AGENTS.md",
    "DECISIONS.md",
    "Makefile",
    "README.md",
    "WRITER.MD",
    "docs/COMMANDS.md",
    "docs/INFRASTRUCTURE.md",
    "docs/backend/API_CONTRACT.md",
    "docs/backend/ARCHITECTURE.md",
    "docs/backend/README.md",
    "docs/backend/TESTING.md",
    "docs/backend/domain-models.md",
    "docs/backend/repositories.md",
    "platform-mock/.ai/rules/index.md",
    "platform-mock/AGENTS.md",
    "platform-mock/app/Http/Controllers/HealthController.php",
    "platform-mock/app/Providers/AppServiceProvider.php",
    "platform-mock/artisan",
    "platform-mock/boost.json",
    "platform-mock/bootstrap/app.php",
    "platform-mock/bootstrap/cache/.gitignore",
    "platform-mock/bootstrap/providers.php",
    "platform-mock/composer.json",
    "platform-mock/composer.lock",
    "platform-mock/config/carrier.php",
    "platform-mock/config/queue.php",
    "platform-mock/config/scramble.php",
    "platform-mock/database/migrations/2026_11_30_000000_create_failed_jobs_table.php",
    "platform-mock/phpstan.neon",
    "platform-mock/phpunit.xml",
    "platform-mock/pint.json",
    "platform-mock/public/index.php",
    "platform-mock/rector.php",
    "platform-mock/routes/api.php",
    "platform-mock/storage/framework/cache/data/.gitignore",
    "platform-mock/storage/framework/sessions/.gitignore",
    "platform-mock/storage/framework/views/.gitignore",
    "platform-mock/storage/logs/.gitignore",
    "platform-mock/tests/Feature/HealthTest.php",
    "platform-mock/tests/Pest.php",
    "platform-mock/tests/TestCase.php",
    "platform-mock/tests/Unit/ArchitectureTest.php",
    "scripts/check-foundation",
    "service/.ai/rules/index.md",
    "service/AGENTS.md",
    "service/app/Http/Controllers/HealthController.php",
    "service/app/Providers/AppServiceProvider.php",
    "service/artisan",
    "service/boost.json",
    "service/bootstrap/app.php",
    "service/bootstrap/cache/.gitignore",
    "service/bootstrap/providers.php",
    "service/composer.json",
    "service/composer.lock",
    "service/config/carrier.php",
    "service/config/queue.php",
    "service/config/scramble.php",
    "service/database/migrations/2026_11_30_000000_create_failed_jobs_table.php",
    "service/phpstan.neon",
    "service/phpunit.xml",
    "service/pint.json",
    "service/public/index.php",
    "service/rector.php",
    "service/routes/api.php",
    "service/storage/framework/cache/data/.gitignore",
    "service/storage/framework/sessions/.gitignore",
    "service/storage/framework/views/.gitignore",
    "service/storage/logs/.gitignore",
    "service/tests/Feature/HealthTest.php",
    "service/tests/Pest.php",
    "service/tests/TestCase.php",
    "service/tests/Unit/ArchitectureTest.php"
  ],
  "createPaths": [
    ".codex/config.toml",
    ".githooks/pre-commit",
    ".gitignore",
    "AGENTS.md",
    "DECISIONS.md",
    "README.md",
    "WRITER.MD",
    "docs/COMMANDS.md",
    "docs/INFRASTRUCTURE.md",
    "docs/backend/API_CONTRACT.md",
    "docs/backend/ARCHITECTURE.md",
    "docs/backend/README.md",
    "docs/backend/TESTING.md",
    "docs/backend/domain-models.md",
    "docs/backend/repositories.md",
    "platform-mock/.ai/rules/index.md",
    "platform-mock/AGENTS.md",
    "platform-mock/app/Http/Controllers/HealthController.php",
    "platform-mock/app/Providers/AppServiceProvider.php",
    "platform-mock/artisan",
    "platform-mock/boost.json",
    "platform-mock/bootstrap/app.php",
    "platform-mock/bootstrap/cache/.gitignore",
    "platform-mock/bootstrap/providers.php",
    "platform-mock/composer.json",
    "platform-mock/composer.lock",
    "platform-mock/config/carrier.php",
    "platform-mock/config/queue.php",
    "platform-mock/config/scramble.php",
    "platform-mock/database/migrations/2026_11_30_000000_create_failed_jobs_table.php",
    "platform-mock/phpstan.neon",
    "platform-mock/phpunit.xml",
    "platform-mock/pint.json",
    "platform-mock/public/index.php",
    "platform-mock/rector.php",
    "platform-mock/routes/api.php",
    "platform-mock/storage/framework/cache/data/.gitignore",
    "platform-mock/storage/framework/sessions/.gitignore",
    "platform-mock/storage/framework/views/.gitignore",
    "platform-mock/storage/logs/.gitignore",
    "platform-mock/tests/Feature/HealthTest.php",
    "platform-mock/tests/Pest.php",
    "platform-mock/tests/TestCase.php",
    "platform-mock/tests/Unit/ArchitectureTest.php",
    "service/.ai/rules/index.md",
    "service/AGENTS.md",
    "service/app/Http/Controllers/HealthController.php",
    "service/app/Providers/AppServiceProvider.php",
    "service/artisan",
    "service/boost.json",
    "service/bootstrap/app.php",
    "service/bootstrap/cache/.gitignore",
    "service/bootstrap/providers.php",
    "service/composer.json",
    "service/composer.lock",
    "service/config/carrier.php",
    "service/config/queue.php",
    "service/config/scramble.php",
    "service/database/migrations/2026_11_30_000000_create_failed_jobs_table.php",
    "service/phpstan.neon",
    "service/phpunit.xml",
    "service/pint.json",
    "service/public/index.php",
    "service/rector.php",
    "service/routes/api.php",
    "service/storage/framework/cache/data/.gitignore",
    "service/storage/framework/sessions/.gitignore",
    "service/storage/framework/views/.gitignore",
    "service/storage/logs/.gitignore",
    "service/tests/Feature/HealthTest.php",
    "service/tests/Pest.php",
    "service/tests/TestCase.php",
    "service/tests/Unit/ArchitectureTest.php"
  ],
  "deletePaths": [],
  "verificationMode": "tdd",
  "checks": [
    {
      "id": "CHECK-004",
      "kind": "tdd",
      "command": "make dev-foundation-check",
      "expected": "RED при отсутствии каркаса, GREEN и QA при готовности приложений, БД и Redis."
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

## TASK-005 · Общая инфраструктура

```json
{
  "id": "TASK-005",
  "stage": "002",
  "title": "Общая инфраструктура",
  "objective": "RED при отсутствии Compose, GREEN и QA после холодного запуска и перезапуска.",
  "agentRole": "infra_writer",
  "executionMode": "writer",
  "dependsOn": [
    "TASK-001",
    "TASK-002",
    "TASK-003"
  ],
  "ownedPaths": [
    ".dockerignore",
    "compose.yaml",
    "infra/nginx/Dockerfile",
    "infra/nginx/default.conf",
    "infra/php/Dockerfile",
    "infra/php/init-secrets.php",
    "infra/php/provision.sh",
    "infra/smoke.sh"
  ],
  "createPaths": [
    ".dockerignore",
    "compose.yaml",
    "infra/nginx/Dockerfile",
    "infra/nginx/default.conf",
    "infra/php/Dockerfile",
    "infra/php/init-secrets.php",
    "infra/php/provision.sh",
    "infra/smoke.sh"
  ],
  "deletePaths": [],
  "verificationMode": "tdd",
  "checks": [
    {
      "id": "CHECK-005",
      "kind": "tdd",
      "command": "make dev-foundation-check",
      "expected": "RED при отсутствии Compose, GREEN и QA после холодного запуска и перезапуска."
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

## TASK-006 · Портал документации

```json
{
  "id": "TASK-006",
  "stage": "002",
  "title": "Портал документации",
  "objective": "RED при отсутствии портала, GREEN и QA после HTTP-проверок документации.",
  "agentRole": "docs_writer",
  "executionMode": "writer",
  "dependsOn": [
    "TASK-001",
    "TASK-002",
    "TASK-003"
  ],
  "ownedPaths": [
    "frontend/AGENTS.md",
    "frontend/content/docs/architecture.mdx",
    "frontend/content/docs/development.mdx",
    "frontend/content/docs/index.mdx",
    "frontend/content/docs/meta.json",
    "frontend/content/docs/scenarios/daily-charge.mdx",
    "frontend/content/docs/scenarios/meta.json",
    "frontend/content/docs/scenarios/notification.mdx",
    "frontend/content/docs/scenarios/opt-in.mdx",
    "frontend/content/docs/scenarios/opt-out.mdx",
    "frontend/content/docs/scenarios/status.mdx",
    "frontend/next-env.d.ts",
    "frontend/next.config.mjs",
    "frontend/package.json",
    "frontend/pnpm-lock.yaml",
    "frontend/postcss.config.mjs",
    "frontend/scripts/check-docs.mjs",
    "frontend/source.config.ts",
    "frontend/src/app/docs/[[...slug]]/page.tsx",
    "frontend/src/app/docs/layout.tsx",
    "frontend/src/app/global.css",
    "frontend/src/app/layout.tsx",
    "frontend/src/lib/source.ts",
    "frontend/tsconfig.json"
  ],
  "createPaths": [
    "frontend/AGENTS.md",
    "frontend/content/docs/architecture.mdx",
    "frontend/content/docs/development.mdx",
    "frontend/content/docs/index.mdx",
    "frontend/content/docs/meta.json",
    "frontend/content/docs/scenarios/daily-charge.mdx",
    "frontend/content/docs/scenarios/meta.json",
    "frontend/content/docs/scenarios/notification.mdx",
    "frontend/content/docs/scenarios/opt-in.mdx",
    "frontend/content/docs/scenarios/opt-out.mdx",
    "frontend/content/docs/scenarios/status.mdx",
    "frontend/next-env.d.ts",
    "frontend/next.config.mjs",
    "frontend/package.json",
    "frontend/pnpm-lock.yaml",
    "frontend/postcss.config.mjs",
    "frontend/scripts/check-docs.mjs",
    "frontend/source.config.ts",
    "frontend/src/app/docs/[[...slug]]/page.tsx",
    "frontend/src/app/docs/layout.tsx",
    "frontend/src/app/global.css",
    "frontend/src/app/layout.tsx",
    "frontend/src/lib/source.ts",
    "frontend/tsconfig.json"
  ],
  "deletePaths": [],
  "verificationMode": "tdd",
  "checks": [
    {
      "id": "CHECK-006",
      "kind": "tdd",
      "command": "make dev-foundation-check",
      "expected": "RED при отсутствии портала, GREEN и QA после HTTP-проверок документации."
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
