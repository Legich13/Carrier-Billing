# Команды

| Команда | Результат |
| --- | --- |
| `docker compose up` | Запуск системы, доступной на портах 8080 и 8081 |
| `make dev-foundation-check` | Холодный старт, деньги через HTTP, обрыв worker после исполнения, STOP, перезапуск и приватность |
| `make dev-test` | Pest обоих приложений в запущенном стеке |
| `make dev-test-filter app=service filter=CarrierConnectionTest` | Точечный тест сервиса из текущей рабочей копии |
| `make dev-test-filter app=platform-mock filter=DatabaseSeederTest` | Проверка порядка и допуска сидирования mock |
| `make dev-arch-check` | Архитектурные правила текущей рабочей копии отдельно для каждого приложения |
| `make dev-lint` | Проверки Pint, Rector и Larastan/PHPStan обоих приложений |
| `make dev-charge-daily` | Ручной подбор оплат расчётного дня и наступивших повторов |
| `make dev-mock-debit-code mock_code=S1000` | Сохранить код ответа Direct Debit в mock |
| `make dev-mock-notify mock_subscriber=… mock_status=REGISTERED mock_timestamp=…` | Доставить операторское событие с исходным временем |
| `make dev-mock-mo mock_subscriber=… mock_message=STOP` | Передать SMS абонента через обратный HTTP-вызов |
| `make dev-mock-journal mock_subscriber=…` | Проверить журналы SMS, регистраций и дебетов mock |
| `make dev-billing-audit` | JSON-запрос через stdin с полями `subscriberId` и `billingDay`, финансовый ответ в stdout |
| `make dev-seed` | Сидирование обеих баз кодом и с профилем запущенных PHP-контейнеров |
| `make dev-seed app=service` | Сидирование выбранного приложения. Второе допустимое имя — `platform-mock` |
| `make dev-docs-check` | OpenAPI обоих приложений и контракт Fumadocs |
| `make dev-plan-test` | Тесты валидатора `plan_mode` |
| `make dev-plan-check plan=plan/project-foundation-fast-tdd phase=current` | Проверка одной задачи |
| `make dev-plan-check-all` | Проверка всех планов `plan_mode` |
| `make quality` | Интеграционный запуск и полный набор проверок |
| `make pre-commit` | Отдельный чистый запуск с проверками |
| `make boost-mcp app=service` | MCP по stdio для приложения подписки |
| `make boost-mcp app=platform-mock` | MCP по stdio для mock |

После изменения сидеров на хосте проверьте рабочую копию через `make dev-test-filter` и `make dev-arch-check`. Для применения изменений к стеку выполните `docker compose up -d --build` с нужными параметрами окружения. Последующие вызовы `make dev-seed` используют уже развёрнутую версию и профиль приложения.

Для работы с MCP сначала запустите стек. В конфигурации Codex используются два именованных сервера, каждый запускает Boost в контейнере нужного приложения. Вход для разработчика отличается от обычного запуска только наличием MCP-клиента и Make.
