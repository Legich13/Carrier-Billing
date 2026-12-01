# EVID-ROUND1-GREEN-COMPATIBILITY-CHECK-013-02

Stage: 005
Task: TASK-006
Check: CHECK-013
Command: make dev-test-filter app=service filter=StopChargeRaceTest
Exit code: 0
Observed at: 2026-11-30T23:14:02Z
Gate: none
Verified manifest SHA-256: none

Expected: Детерминированы два порядка STOP и оплаты, после подтверждения отключения не начинается ни одной новой отправки.

Observed: Проверены повторный STOP при неопределённом согласии и потеря ответа отключения. Tests:    10 passed (180 assertions) Запуск завершён 2026-11-30T23:13:22.369Z. SHA-256 исходного локального протокола — b85ad5a31fb671f226b572fefb309872a99eaab536de3b92ff2ca7fd36743d27.

Redacted: yes
Limitations: Целевая повторная проверка при доработке реализации.
