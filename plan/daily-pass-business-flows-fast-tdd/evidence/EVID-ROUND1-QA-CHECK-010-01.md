# EVID-ROUND1-QA-CHECK-010-01

Stage: 005
Task: TASK-006
Check: CHECK-010
Command: make dev-test-filter app=service filter=SubscriptionNotificationTest
Exit code: 0
Observed at: 2026-11-30T23:14:02Z
Gate: none
Verified manifest SHA-256: none

Expected: Повтор, устаревшее событие и непрозрачный alias не создают посторонней оплаты и не отменяют STOP.

Observed: Проверены отзыв согласия во время HTTP и при секундной точности уведомления. Tests:    9 passed (117 assertions) Запуск завершён 2026-11-30T23:13:51.268Z. SHA-256 исходного локального протокола — 1f3865b44ec052aba1171702e7356cbfd41e5d4110f704af70f164a5a698e639.

Redacted: yes
Limitations: Целевая повторная проверка при доработке реализации.
