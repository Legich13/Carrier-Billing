# EVID-ROUND1-FIXED-QA-CHECK-010-01

Stage: 005
Task: TASK-006
Check: CHECK-010
Command: make dev-test-filter app=service filter=SubscriptionNotificationTest
Exit code: 0
Observed at: 2026-11-30T23:16:54Z
Gate: none
Verified manifest SHA-256: none

Expected: Повтор, устаревшее событие и непрозрачный alias не создают посторонней оплаты и не отменяют STOP.

Observed: Проверены отзыв согласия во время HTTP и при секундной точности уведомления. Tests:    10 passed (123 assertions) Запуск завершён 2026-11-30T23:16:27.483Z. SHA-256 исходного локального протокола — 04448be5449bc05862d19e146e8f781b16234aacad32f6f34cc30236b6579c99.

Redacted: yes
Limitations: Целевая повторная проверка при доработке реализации.
