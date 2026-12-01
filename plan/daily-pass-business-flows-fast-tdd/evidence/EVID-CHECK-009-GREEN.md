# EVID-CHECK-009-GREEN

Stage: 003
Task: TASK-006
Check: CHECK-009
Command: make dev-test-filter app=service filter=OptInTest
Exit code: 0
Observed at: 2026-11-30T22:37:59Z
Gate: none
Verified manifest SHA-256: none

Expected: Параллельные запросы создают одну регистрацию и одно уведомление, ошибки и MSISDN проверены.

Observed: Tests:    4 passed (31 assertions) Хеш локального обезличиваемого протокола команды: b2373dfb4c57b316af9773595c2507531f18071874302d7863fc62f7eb2425f3.

Redacted: yes
Limitations: Проверка охватывает указанную операцию и окружение.
