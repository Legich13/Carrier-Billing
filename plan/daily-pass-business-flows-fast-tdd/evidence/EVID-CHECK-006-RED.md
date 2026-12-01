# EVID-CHECK-006-RED

Stage: 002
Task: TASK-005
Check: CHECK-006
Command: make dev-test-filter app=platform-mock filter=CarrierMessagingTest
Exit code: 2
Observed at: 2026-11-30T22:21:42Z
Gate: none
Verified manifest SHA-256: none

Expected: В журнале MT видны принятые сообщения, MO достигает callback сервиса с полями §C.

Observed: POST /sms/send: ожидался HTTP 200, получен 404; mock:mo ещё не зарегистрирована. Хеш локального обезличиваемого протокола команды: 48c92237a1426a1652899ca843c1e9dbdcfd5bf740b086d5215cd1be503bd563.

Redacted: yes
Limitations: Проверка охватывает указанную операцию и окружение.
