# Соответствие архитектуре

ARCHITECTURE.md SHA-256 b38c6587ccde1508cfe2855454ae796bcb25e1df0df03b65432c9fd0ed12ea8d

- ARCH-API-001
- ARCH-API-002
- ARCH-APP-001
- ARCH-APP-002
- ARCH-APP-003
- ARCH-BE-001
- ARCH-BE-002
- ARCH-BE-003
- ARCH-BE-004
- ARCH-DI-001
- ARCH-DOC-001
- ARCH-ENF-001
- ARCH-MOD-001
- ARCH-PLAN-001
- ARCH-SEC-001
- ARCH-SEED-001

Deviations: none

## Проверки реализации

| Граница | Где она реализована | Наблюдаемая проверка |
| --- | --- | --- |
| Приложения и хранение | В `compose.yaml` worker и scheduler используют PHP-образ сервиса. Миграции каждого приложения работают со своей базой. | [Холодный запуск, повторное сидирование, смена профиля и рестарт](evidence/EVID-CHECK-019-QA.md) |
| HTTP и модули | `service/app/Providers/CarrierServiceProvider.php` связывает контракты дебета, подписки и SMS с HTTP-адаптерами. Входы объявлены в `routes/api.php` каждого приложения. | [Привязки и смена профиля](evidence/EVID-CHECK-018-QA.md), [формат ответа дебета](evidence/EVID-CHECK-005-QA.md) |
| Деньги и STOP | `PostgresSubscriberGuard` удерживает блокировку на абоненте, пока оператор отвечает. Попытка и результат сохраняются отдельными транзакциями. | [Два порядка гонки](evidence/EVID-CHECK-013-QA.md), [проверка чувствительности теста к снятию блокировки](evidence/EVID-STOP-MUTATION-RED.md) |
| Очередь и SMS | `ChargeSubscriberForDay` и `SendPendingSms` получают идентификаторы. Суточные операции и намерения отправки сохраняются в PostgreSQL. | [Потеря ответа, повторы и квитанция](evidence/EVID-CHECK-012-QA.md), [доставка MT](evidence/EVID-CHECK-016-QA.md) |
| Документация | Пять страниц сценариев описывают публичные входы. Проверка документации сопоставляет каждую объявленную операцию со спецификацией её владельца. | `make dev-docs-check` в составе `make quality` |
