# EVID-ROUND1-GREEN-CHECK-013-01

Stage: 005
Task: TASK-006
Check: CHECK-013
Command: make dev-test-filter app=service filter=StopChargeRaceTest
Exit code: 0
Observed at: 2026-11-30T23:10:01Z
Gate: none
Verified manifest SHA-256: none

Expected: Детерминированы два порядка STOP и оплаты, после подтверждения отключения не начинается ни одной новой отправки.

Observed: Проверены повторный STOP при неопределённом согласии и потеря ответа отключения. Tests:    8 passed (147 assertions) Запуск завершён 2026-11-30T23:09:11.012Z. SHA-256 исходного локального протокола — 1061d0fff9d348ca44a35a78ecb0483f81b39a4628ebb5a780d459a13f82a29e.

Redacted: yes
Limitations: Целевая повторная проверка при доработке реализации.
