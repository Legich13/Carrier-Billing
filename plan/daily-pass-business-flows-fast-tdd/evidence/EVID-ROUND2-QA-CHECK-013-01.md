# EVID-ROUND2-QA-CHECK-013-01

Stage: 005
Task: TASK-006
Check: CHECK-013
Command: make dev-test-filter app=service filter=StopChargeRaceTest
Exit code: 0
Observed at: 2026-11-30T23:33:31Z
Gate: none
Verified manifest SHA-256: none

Expected: Детерминированы два порядка STOP и оплаты, после подтверждения отключения не начинается ни одной новой отправки.

Observed: Проверены повторный STOP при неопределённом согласии и потеря ответа отключения. Tests:    10 passed (180 assertions) Запуск завершён 2026-11-30T23:33:07.568Z. SHA-256 исходного локального протокола — 475ba1db4ae8b6338ad7c6ea09e419f2e1ba231f15e25118ffd1740f1b246e07.

Redacted: yes
Limitations: Целевая повторная проверка при доработке реализации.
