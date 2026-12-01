# EVID-CHECK-016-GREEN

Stage: 003
Task: TASK-006
Check: CHECK-016
Command: make dev-test-filter app=service filter=SmsDeliveryTest
Exit code: 0
Observed at: 2026-11-30T22:38:21Z
Gate: none
Verified manifest SHA-256: none

Expected: Приветствие, прощание и квитанция имеют один intent на событие; при неоднозначности MT повтор исключён.

Observed: Tests:    2 passed (21 assertions) Хеш локального обезличиваемого протокола команды: 89266585745a015c56aa8ddb8c13354229c0dc4ae2daa780ec4818337e734de5.

Redacted: yes
Limitations: Проверка охватывает указанную операцию и окружение.
