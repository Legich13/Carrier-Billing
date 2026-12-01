# EVID-CHECK-014-QA

Stage: 004
Task: TASK-006
Check: CHECK-014
Command: make dev-test-filter app=service filter=ShowSubscriberStatusTest
Exit code: 0
Observed at: 2026-11-30T22:46:44Z
Gate: none
Verified manifest SHA-256: none

Expected: Известный, неизвестный и неверный идентификаторы дают 200, 404 и 422; чтение не меняет состояние.

Observed: Tests:    3 passed (45 assertions) Хеш локального обезличиваемого протокола команды: 56f20717cee617f79b4f8d9cc10c8385bac62825bf67561c0c2281e35d04e4f9.

Redacted: yes
Limitations: Проверка охватывает указанную операцию и окружение.
