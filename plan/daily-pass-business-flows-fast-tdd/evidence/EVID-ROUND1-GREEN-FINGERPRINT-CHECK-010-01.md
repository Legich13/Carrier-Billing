# EVID-ROUND1-GREEN-FINGERPRINT-CHECK-010-01

Stage: 005
Task: TASK-006
Check: CHECK-010
Command: make dev-test-filter app=service filter=SubscriptionNotificationTest
Exit code: 0
Observed at: 2026-11-30T23:15:21Z
Gate: none
Verified manifest SHA-256: none

Expected: Повтор, устаревшее событие и непрозрачный alias не создают посторонней оплаты и не отменяют STOP.

Observed: Проверены отзыв согласия во время HTTP и при секундной точности уведомления. Tests:    10 passed (123 assertions) Запуск завершён 2026-11-30T23:14:56.438Z. SHA-256 исходного локального протокола — a6d6ee080db180992653e8f24507925111c8d79ae524e2a6c16b1835a5aed7d6.

Redacted: yes
Limitations: Целевая повторная проверка при доработке реализации.
