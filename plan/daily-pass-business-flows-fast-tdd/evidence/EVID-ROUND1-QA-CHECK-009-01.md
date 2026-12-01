# EVID-ROUND1-QA-CHECK-009-01

Stage: 005
Task: TASK-006
Check: CHECK-009
Command: make dev-test-filter app=service filter=OptInTest
Exit code: 0
Observed at: 2026-11-30T23:14:02Z
Gate: none
Verified manifest SHA-256: none

Expected: Параллельные запросы создают одну регистрацию и одно уведомление, ошибки и MSISDN проверены.

Observed: Tests:    4 passed (31 assertions) Запуск завершён 2026-11-30T23:13:48.246Z. SHA-256 исходного локального протокола — c27ea2ae26a89694916b3b8fcf15ae58cccf5fc75fcfe0ef22a3cb0fad968fd8.

Redacted: yes
Limitations: Целевая повторная проверка при доработке реализации.
