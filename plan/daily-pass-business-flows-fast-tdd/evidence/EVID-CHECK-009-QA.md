# EVID-CHECK-009-QA

Stage: 004
Task: TASK-006
Check: CHECK-009
Command: make dev-test-filter app=service filter=OptInTest
Exit code: 0
Observed at: 2026-11-30T22:46:32Z
Gate: none
Verified manifest SHA-256: none

Expected: Параллельные запросы создают одну регистрацию и одно уведомление, ошибки и MSISDN проверены.

Observed: Tests:    4 passed (31 assertions) Хеш локального обезличиваемого протокола команды: 3b465a4df00c66ef389f9eebe793ce27602f14df35351de116cd05fbd6972381.

Redacted: yes
Limitations: Проверка охватывает указанную операцию и окружение.
