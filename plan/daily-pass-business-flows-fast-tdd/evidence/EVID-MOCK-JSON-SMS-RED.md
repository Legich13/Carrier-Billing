# EVID-MOCK-JSON-SMS-RED

Stage: 003
Task: TASK-005
Check: CHECK-006
Command: make dev-test-filter app=platform-mock filter=CarrierMessagingTest
Exit code: 2
Observed at: 2026-11-30T22:34:41Z
Gate: none
Verified manifest SHA-256: none

Expected: В журнале MT видны принятые сообщения, MO достигает callback сервиса с полями §C.

Observed: Проверка границы сообщения ожидала 422, получено 200. Запуск завершён 2026-11-30T22:29:55.909Z. SHA-256 исходного локального протокола — 27fd41b5e3eb1617e1f8cf380a527df4b4142c3890158be640b1ce12cf47ed5a.

Redacted: yes
Limitations: Целевая повторная проверка при доработке реализации.
