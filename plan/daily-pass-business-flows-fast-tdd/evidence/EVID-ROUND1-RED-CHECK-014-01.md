# EVID-ROUND1-RED-CHECK-014-01

Stage: 005
Task: TASK-006
Check: CHECK-014
Command: make dev-test-filter app=service filter=ShowSubscriberStatusTest
Exit code: 2
Observed at: 2026-11-30T23:08:29Z
Gate: none
Verified manifest SHA-256: none

Expected: Известный, неизвестный и неверный идентификаторы дают 200, 404 и 422; чтение не меняет состояние.

Observed: Проверено чтение штатного демоабонента до первого действия. Tests:    1 failed, 3 passed (47 assertions) Запуск завершён 2026-11-30T23:07:41.986Z. SHA-256 исходного локального протокола — b90defae5a8bbc41d6770f87aa2b3fd54622ecf3a87a8588e6c227dd6a0e56ee.

Redacted: yes
Limitations: Целевая повторная проверка при доработке реализации.
