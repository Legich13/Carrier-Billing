# EVID-ROUND2-QA-CHECK-014-01

Stage: 005
Task: TASK-006
Check: CHECK-014
Command: make dev-test-filter app=service filter=ShowSubscriberStatusTest
Exit code: 0
Observed at: 2026-11-30T23:33:31Z
Gate: none
Verified manifest SHA-256: none

Expected: Известный, неизвестный и неверный идентификаторы дают 200, 404 и 422; чтение не меняет состояние.

Observed: Проверено чтение штатного демоабонента до первого действия. Tests:    4 passed (53 assertions) Запуск завершён 2026-11-30T23:33:09.911Z. SHA-256 исходного локального протокола — 233adae29948d581a72d2bf20ea06661856f2c036b3a716f0a9859b938489d10.

Redacted: yes
Limitations: Целевая повторная проверка при доработке реализации.
