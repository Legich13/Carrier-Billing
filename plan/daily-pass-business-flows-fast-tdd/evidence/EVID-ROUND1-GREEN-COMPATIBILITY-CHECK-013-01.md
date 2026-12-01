# EVID-ROUND1-GREEN-COMPATIBILITY-CHECK-013-01

Stage: 005
Task: TASK-006
Check: CHECK-013
Command: make dev-test-filter app=service filter=StopChargeRaceTest
Exit code: 2
Observed at: 2026-11-30T23:13:03Z
Gate: none
Verified manifest SHA-256: none

Expected: Детерминированы два порядка STOP и оплаты, после подтверждения отключения не начинается ни одной новой отправки.

Observed: Проверены повторный STOP при неопределённом согласии и потеря ответа отключения. Tests:    2 failed, 8 passed (162 assertions) Запуск завершён 2026-11-30T23:12:49.994Z. SHA-256 исходного локального протокола — 058bebacb89dd52ee78cf0fc4acc192335a0763312a55907f5fc8f08aa7da842.

Redacted: yes
Limitations: Целевая повторная проверка при доработке реализации.
