# EVID-ROUND1-GREEN-BOUNDARY-CHECK-013-01

Stage: 005
Task: TASK-006
Check: CHECK-013
Command: make dev-test-filter app=service filter=StopChargeRaceTest
Exit code: 0
Observed at: 2026-11-30T23:13:03Z
Gate: none
Verified manifest SHA-256: none

Expected: Детерминированы два порядка STOP и оплаты, после подтверждения отключения не начинается ни одной новой отправки.

Observed: Проверены повторный STOP при неопределённом согласии и потеря ответа отключения. Tests:    9 passed (162 assertions) Запуск завершён 2026-11-30T23:11:47.487Z. SHA-256 исходного локального протокола — 32ac9f233e98366929a6d51d4a526331e51e4b5a84ae88002685d9b30ccc80de.

Redacted: yes
Limitations: Целевая повторная проверка при доработке реализации.
