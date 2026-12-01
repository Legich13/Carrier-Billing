# EVID-ROUND1-QA-CHECK-014-01

Stage: 005
Task: TASK-006
Check: CHECK-014
Command: make dev-test-filter app=service filter=ShowSubscriberStatusTest
Exit code: 0
Observed at: 2026-11-30T23:14:03Z
Gate: none
Verified manifest SHA-256: none

Expected: Известный, неизвестный и неверный идентификаторы дают 200, 404 и 422; чтение не меняет состояние.

Observed: Проверено чтение штатного демоабонента до первого действия. Tests:    4 passed (53 assertions) Запуск завершён 2026-11-30T23:14:01.936Z. SHA-256 исходного локального протокола — 14f4f54d807254ef0fabc5c26ee383808489fa630a7c4d904d7e58f4117c5a36.

Redacted: yes
Limitations: Целевая повторная проверка при доработке реализации.
