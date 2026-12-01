# EVID-ROUND1-RED-CHECK-010-01

Stage: 005
Task: TASK-006
Check: CHECK-010
Command: make dev-test-filter app=service filter=SubscriptionNotificationTest
Exit code: 2
Observed at: 2026-11-30T23:08:29Z
Gate: none
Verified manifest SHA-256: none

Expected: Повтор, устаревшее событие и непрозрачный alias не создают посторонней оплаты и не отменяют STOP.

Observed: Проверены отзыв согласия во время HTTP и при секундной точности уведомления. Tests:    3 failed, 4 passed (70 assertions) Запуск завершён 2026-11-30T23:07:39.544Z. SHA-256 исходного локального протокола — d688d414ff36d366ef51e36958e76152aeae900d8ae91667037e4119e2e79fb4.

Redacted: yes
Limitations: Целевая повторная проверка при доработке реализации.
