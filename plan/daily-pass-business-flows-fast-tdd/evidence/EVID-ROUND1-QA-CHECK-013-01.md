# EVID-ROUND1-QA-CHECK-013-01

Stage: 005
Task: TASK-006
Check: CHECK-013
Command: make dev-test-filter app=service filter=StopChargeRaceTest
Exit code: 0
Observed at: 2026-11-30T23:14:03Z
Gate: none
Verified manifest SHA-256: none

Expected: Детерминированы два порядка STOP и оплаты, после подтверждения отключения не начинается ни одной новой отправки.

Observed: Проверены повторный STOP при неопределённом согласии и потеря ответа отключения. Tests:    10 passed (180 assertions) Запуск завершён 2026-11-30T23:13:59.503Z. SHA-256 исходного локального протокола — 40b0a2d66d96c7bf34e8b391fc580bd84db84b61d6f832c8ed2ca2529a288144.

Redacted: yes
Limitations: Целевая повторная проверка при доработке реализации.
