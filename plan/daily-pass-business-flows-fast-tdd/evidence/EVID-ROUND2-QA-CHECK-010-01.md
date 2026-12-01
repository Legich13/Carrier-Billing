# EVID-ROUND2-QA-CHECK-010-01

Stage: 005
Task: TASK-006
Check: CHECK-010
Command: make dev-test-filter app=service filter=SubscriptionNotificationTest
Exit code: 0
Observed at: 2026-11-30T23:33:31Z
Gate: none
Verified manifest SHA-256: none

Expected: Повтор, устаревшее событие и непрозрачный alias не создают посторонней оплаты и не отменяют STOP.

Observed: Проверены операторские отзывы разной точности, повтор события и границы нового явного согласия. Tests:    17 passed (241 assertions) Запуск завершён 2026-11-30T23:33:02.326Z. SHA-256 исходного локального протокола — c84d9af2d1321ab84ca83f639f39c44e564a75d76c5ad5d1c50017db84337eed.

Redacted: yes
Limitations: Целевая повторная проверка при доработке реализации.
