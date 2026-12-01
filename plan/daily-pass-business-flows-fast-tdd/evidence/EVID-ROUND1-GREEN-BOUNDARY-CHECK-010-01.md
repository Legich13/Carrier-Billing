# EVID-ROUND1-GREEN-BOUNDARY-CHECK-010-01

Stage: 005
Task: TASK-006
Check: CHECK-010
Command: make dev-test-filter app=service filter=SubscriptionNotificationTest
Exit code: 0
Observed at: 2026-11-30T23:13:03Z
Gate: none
Verified manifest SHA-256: none

Expected: Повтор, устаревшее событие и непрозрачный alias не создают посторонней оплаты и не отменяют STOP.

Observed: Проверены отзыв согласия во время HTTP и при секундной точности уведомления. Tests:    9 passed (117 assertions) Запуск завершён 2026-11-30T23:11:50.437Z. SHA-256 исходного локального протокола — abdc09b705c415c7a10ad3d55b075a275fcd6bfe9d512f2bc564d626d7c908f9.

Redacted: yes
Limitations: Целевая повторная проверка при доработке реализации.
