# EVID-ROUND1-FINAL-QA-CHECK-010-01

Stage: 005
Task: TASK-006
Check: CHECK-010
Command: make dev-test-filter app=service filter=SubscriptionNotificationTest
Exit code: 0
Observed at: 2026-11-30T23:15:21Z
Gate: none
Verified manifest SHA-256: none

Expected: Повтор, устаревшее событие и непрозрачный alias не создают посторонней оплаты и не отменяют STOP.

Observed: Проверены отзыв согласия во время HTTP и при секундной точности уведомления. Tests:    10 passed (123 assertions) Запуск завершён 2026-11-30T23:15:21.187Z. SHA-256 исходного локального протокола — 572e81c95ac3786d64be9ccf2a4a08ae4f6536c73a5f86ef6dd95aeb3d4bdb0d.

Redacted: yes
Limitations: Целевая повторная проверка при доработке реализации.
