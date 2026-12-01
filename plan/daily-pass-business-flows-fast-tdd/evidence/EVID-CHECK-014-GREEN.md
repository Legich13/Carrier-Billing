# EVID-CHECK-014-GREEN

Stage: 003
Task: TASK-006
Check: CHECK-014
Command: make dev-test-filter app=service filter=ShowSubscriberStatusTest
Exit code: 0
Observed at: 2026-11-30T22:38:13Z
Gate: none
Verified manifest SHA-256: none

Expected: Известный, неизвестный и неверный идентификаторы дают 200, 404 и 422; чтение не меняет состояние.

Observed: Tests:    3 passed (45 assertions) Хеш локального обезличиваемого протокола команды: 9053ec8050409ec796c77a95ea3c0ae63d13c66899b020ec434b9a76c7b5a1c3.

Redacted: yes
Limitations: Проверка охватывает указанную операцию и окружение.
