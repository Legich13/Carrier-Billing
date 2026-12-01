# EVID-ROUND2-FIXED-QA-CHECK-009-01

Stage: 005
Task: TASK-006
Check: CHECK-009
Command: make dev-test-filter app=service filter=OptInTest
Exit code: 0
Observed at: 2026-11-30T23:34:06Z
Gate: none
Verified manifest SHA-256: none

Expected: Параллельные запросы создают одну регистрацию и одно уведомление, ошибки и MSISDN проверены.

Observed: Tests:    4 passed (31 assertions) Запуск завершён 2026-11-30T23:33:49.443Z. SHA-256 исходного локального протокола — 2ce98b36f6f4db4411c5b74f2912c8dd339c1505fdf5c4fb671a9c1d9179d176.

Redacted: yes
Limitations: Целевая повторная проверка при доработке реализации.
