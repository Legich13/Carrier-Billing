# EVID-ROUND1-RED-BOUNDARY-CHECK-010-01

Stage: 005
Task: TASK-006
Check: CHECK-010
Command: make dev-test-filter app=service filter=SubscriptionNotificationTest
Exit code: 2
Observed at: 2026-11-30T23:11:28Z
Gate: none
Verified manifest SHA-256: none

Expected: Повтор, устаревшее событие и непрозрачный alias не создают посторонней оплаты и не отменяют STOP.

Observed: Проверены отзыв согласия во время HTTP и при секундной точности уведомления. Tests:    1 failed, 8 passed (111 assertions) Запуск завершён 2026-11-30T23:11:19.682Z. SHA-256 исходного локального протокола — 10735f38983a28f576cb048ef0c3f85734907b385925c6c790cf5f6d159096de.

Redacted: yes
Limitations: Целевая повторная проверка при доработке реализации.
