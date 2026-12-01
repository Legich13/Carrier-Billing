# EVID-ROUND1-RED-FINGERPRINT-CHECK-010-01

Stage: 005
Task: TASK-006
Check: CHECK-010
Command: make dev-test-filter app=service filter=SubscriptionNotificationTest
Exit code: 2
Observed at: 2026-11-30T23:15:21Z
Gate: none
Verified manifest SHA-256: none

Expected: Повтор, устаревшее событие и непрозрачный alias не создают посторонней оплаты и не отменяют STOP.

Observed: Проверены отзыв согласия во время HTTP и при секундной точности уведомления. Tests:    1 failed, 9 passed (122 assertions) Запуск завершён 2026-11-30T23:14:39.682Z. SHA-256 исходного локального протокола — b47f9898c0ef53fa86fafe9312fc684befe6ea4d392609e668eeed7efd00e5e9.

Redacted: yes
Limitations: Целевая повторная проверка при доработке реализации.
