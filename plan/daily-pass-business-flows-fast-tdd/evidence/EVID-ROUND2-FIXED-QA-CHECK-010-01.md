# EVID-ROUND2-FIXED-QA-CHECK-010-01

Stage: 005
Task: TASK-006
Check: CHECK-010
Command: make dev-test-filter app=service filter=SubscriptionNotificationTest
Exit code: 0
Observed at: 2026-11-30T23:34:06Z
Gate: none
Verified manifest SHA-256: none

Expected: Повтор, устаревшее событие и непрозрачный alias не создают посторонней оплаты и не отменяют STOP.

Observed: Проверены операторские отзывы разной точности, повтор события и границы нового явного согласия. Tests:    17 passed (241 assertions) Запуск завершён 2026-11-30T23:33:46.981Z. SHA-256 исходного локального протокола — 6034ab7c9e6f476f897656bcdb9cf53590ed32bfc9d5016ca68eacf3693049db.

Redacted: yes
Limitations: Целевая повторная проверка при доработке реализации.
