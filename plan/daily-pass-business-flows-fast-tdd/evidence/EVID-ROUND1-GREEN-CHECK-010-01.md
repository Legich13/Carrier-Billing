# EVID-ROUND1-GREEN-CHECK-010-01

Stage: 005
Task: TASK-006
Check: CHECK-010
Command: make dev-test-filter app=service filter=SubscriptionNotificationTest
Exit code: 0
Observed at: 2026-11-30T23:10:01Z
Gate: none
Verified manifest SHA-256: none

Expected: Повтор, устаревшее событие и непрозрачный alias не создают посторонней оплаты и не отменяют STOP.

Observed: Проверены отзыв согласия во время HTTP и при секундной точности уведомления. Tests:    7 passed (81 assertions) Запуск завершён 2026-11-30T23:09:13.838Z. SHA-256 исходного локального протокола — f6313f123e8d627ee65c441b60c03f1072e75898ea5c4d5c586692bdc29eb8e1.

Redacted: yes
Limitations: Целевая повторная проверка при доработке реализации.
