# EVID-ROUND1-FIXED-QA-CHECK-009-01

Stage: 005
Task: TASK-006
Check: CHECK-009
Command: make dev-test-filter app=service filter=OptInTest
Exit code: 0
Observed at: 2026-11-30T23:16:54Z
Gate: none
Verified manifest SHA-256: none

Expected: Параллельные запросы создают одну регистрацию и одно уведомление, ошибки и MSISDN проверены.

Observed: Tests:    4 passed (31 assertions) Запуск завершён 2026-11-30T23:16:24.674Z. SHA-256 исходного локального протокола — 7f865a4a4c8f7ff3cb2e892655476c6d90d7ba8ef8f7a05fa35387aaff1514f5.

Redacted: yes
Limitations: Целевая повторная проверка при доработке реализации.
