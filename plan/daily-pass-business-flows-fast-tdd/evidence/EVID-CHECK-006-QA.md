# EVID-CHECK-006-QA

Stage: 004
Task: TASK-005
Check: CHECK-006
Command: make dev-test-filter app=platform-mock filter=CarrierMessagingTest
Exit code: 0
Observed at: 2026-11-30T22:45:38Z
Gate: none
Verified manifest SHA-256: none

Expected: В журнале MT видны принятые сообщения, MO достигает callback сервиса с полями §C.

Observed: Tests:    3 passed (14 assertions) Хеш локального обезличиваемого протокола команды: df550f246c9bf340acef5f99a7028fb85a8923e9853fe563e59a15f6c4a3f91e.

Redacted: yes
Limitations: Проверка охватывает указанную операцию и окружение.
