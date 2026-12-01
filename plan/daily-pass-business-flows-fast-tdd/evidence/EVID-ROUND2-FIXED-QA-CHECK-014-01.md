# EVID-ROUND2-FIXED-QA-CHECK-014-01

Stage: 005
Task: TASK-006
Check: CHECK-014
Command: make dev-test-filter app=service filter=ShowSubscriberStatusTest
Exit code: 0
Observed at: 2026-11-30T23:34:06Z
Gate: none
Verified manifest SHA-256: none

Expected: Известный, неизвестный и неверный идентификаторы дают 200, 404 и 422; чтение не меняет состояние.

Observed: Проверено чтение штатного демоабонента до первого действия. Tests:    4 passed (53 assertions) Запуск завершён 2026-11-30T23:33:54.949Z. SHA-256 исходного локального протокола — 742db2d3280b67c80e75a81c85d5a31c4fa6d5e333204934b62429abdb5075fc.

Redacted: yes
Limitations: Целевая повторная проверка при доработке реализации.
