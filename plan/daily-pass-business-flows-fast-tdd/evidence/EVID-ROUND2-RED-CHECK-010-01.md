# EVID-ROUND2-RED-CHECK-010-01

Stage: 005
Task: TASK-006
Check: CHECK-010
Command: make dev-test-filter app=service filter=SubscriptionNotificationTest
Exit code: 2
Observed at: 2026-11-30T23:31:13Z
Gate: none
Verified manifest SHA-256: none

Expected: Повтор, устаревшее событие и непрозрачный alias не создают посторонней оплаты и не отменяют STOP.

Observed: Проверены операторские отзывы разной точности, повтор события и границы нового явного согласия. Tests:    7 failed, 10 passed (209 assertions) Запуск завершён 2026-11-30T23:30:40.076Z. SHA-256 исходного локального протокола — f293580b405e5dad0de9f0f27d95204e9f6a2104387255055f3d9c41b749fc6e.

Redacted: yes
Limitations: Целевая повторная проверка при доработке реализации.
