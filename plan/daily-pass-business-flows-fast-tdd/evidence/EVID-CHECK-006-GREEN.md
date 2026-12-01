# EVID-CHECK-006-GREEN

Stage: 003
Task: TASK-005
Check: CHECK-006
Command: make dev-test-filter app=platform-mock filter=CarrierMessagingTest
Exit code: 0
Observed at: 2026-11-30T22:28:08Z
Gate: none
Verified manifest SHA-256: none

Expected: В журнале MT видны принятые сообщения, MO достигает callback сервиса с полями §C.

Observed: Tests:    2 passed (11 assertions) Хеш локального обезличиваемого протокола команды: b7622b475e291c84de33d98bd60f93092dfd0657175270120d2dd90bb3ad0304.

Redacted: yes
Limitations: Проверка охватывает указанную операцию и окружение.
