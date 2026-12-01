# EVID-CHECK-016-RED

Stage: 002
Task: TASK-006
Check: CHECK-016
Command: make dev-test-filter app=service filter=SmsDeliveryTest
Exit code: 2
Observed at: 2026-11-30T22:22:23Z
Gate: none
Verified manifest SHA-256: none

Expected: Приветствие, прощание и квитанция имеют один intent на событие; при неоднозначности MT повтор исключён.

Observed: Публичная операция из сценария ещё отсутствует. Expected response status code [200] but received 404. Хеш локального обезличиваемого протокола команды: 1b000b1bd4bd5079a3f0d7111800f08c51885cbf9f1f715945f0ed0a4a967a7e.

Redacted: yes
Limitations: Проверка охватывает указанную операцию и окружение.
