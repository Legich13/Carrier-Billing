# EVID-ROUND2-GREEN-CHECK-010-01

Stage: 005
Task: TASK-006
Check: CHECK-010
Command: make dev-test-filter app=service filter=SubscriptionNotificationTest
Exit code: 0
Observed at: 2026-11-30T23:33:31Z
Gate: none
Verified manifest SHA-256: none

Expected: Повтор, устаревшее событие и непрозрачный alias не создают посторонней оплаты и не отменяют STOP.

Observed: Проверены операторские отзывы разной точности, повтор события и границы нового явного согласия. Tests:    17 passed (241 assertions) Запуск завершён 2026-11-30T23:31:59.646Z. SHA-256 исходного локального протокола — 3e4c769125d6d0c9c1643af586d43cf3cccd597e4b011632e5c59dccd199f1e4.

Redacted: yes
Limitations: Целевая повторная проверка при доработке реализации.
