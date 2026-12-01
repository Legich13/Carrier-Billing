# EVID-CHECK-014-RED

Stage: 002
Task: TASK-006
Check: CHECK-014
Command: make dev-test-filter app=service filter=ShowSubscriberStatusTest
Exit code: 2
Observed at: 2026-11-30T22:22:20Z
Gate: none
Verified manifest SHA-256: none

Expected: Известный, неизвестный и неверный идентификаторы дают 200, 404 и 422; чтение не меняет состояние.

Observed: Публичная операция из сценария ещё отсутствует. Expected response status code [422] but received 404. Хеш локального обезличиваемого протокола команды: 70f99230785ed29ba1e78033e7bd1bd953ea335d7d18dfc6b8da4a4fc484d62d.

Redacted: yes
Limitations: Проверка охватывает указанную операцию и окружение.
