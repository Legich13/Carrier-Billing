# EVID-ROUND1-FINAL-QA-CHECK-009-01

Stage: 005
Task: TASK-006
Check: CHECK-009
Command: make dev-test-filter app=service filter=OptInTest
Exit code: 0
Observed at: 2026-11-30T23:15:21Z
Gate: none
Verified manifest SHA-256: none

Expected: Параллельные запросы создают одну регистрацию и одно уведомление, ошибки и MSISDN проверены.

Observed: Tests:    4 passed (31 assertions) Запуск завершён 2026-11-30T23:15:18.345Z. SHA-256 исходного локального протокола — 938b65a0c052bbf97c07d19f35759c9dfcebd4a0d1021d00192b439312330658.

Redacted: yes
Limitations: Целевая повторная проверка при доработке реализации.
