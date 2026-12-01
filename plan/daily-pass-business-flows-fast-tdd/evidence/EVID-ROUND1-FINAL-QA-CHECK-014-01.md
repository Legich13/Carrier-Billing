# EVID-ROUND1-FINAL-QA-CHECK-014-01

Stage: 005
Task: TASK-006
Check: CHECK-014
Command: make dev-test-filter app=service filter=ShowSubscriberStatusTest
Exit code: 0
Observed at: 2026-11-30T23:16:07Z
Gate: none
Verified manifest SHA-256: none

Expected: Известный, неизвестный и неверный идентификаторы дают 200, 404 и 422; чтение не меняет состояние.

Observed: Проверено чтение штатного демоабонента до первого действия. Tests:    4 passed (53 assertions) Запуск завершён 2026-11-30T23:15:32.259Z. SHA-256 исходного локального протокола — d918812131f692cf3ee4d3ff45b0600e320e5ecde8d43465fe4a191ef4a2389c.

Redacted: yes
Limitations: Целевая повторная проверка при доработке реализации.
