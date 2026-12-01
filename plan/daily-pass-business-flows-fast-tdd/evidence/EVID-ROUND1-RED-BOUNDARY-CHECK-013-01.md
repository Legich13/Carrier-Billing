# EVID-ROUND1-RED-BOUNDARY-CHECK-013-01

Stage: 005
Task: TASK-006
Check: CHECK-013
Command: make dev-test-filter app=service filter=StopChargeRaceTest
Exit code: 2
Observed at: 2026-11-30T23:11:28Z
Gate: none
Verified manifest SHA-256: none

Expected: Детерминированы два порядка STOP и оплаты, после подтверждения отключения не начинается ни одной новой отправки.

Observed: Проверены повторный STOP при неопределённом согласии и потеря ответа отключения. Tests:    1 failed, 8 passed (155 assertions) Запуск завершён 2026-11-30T23:11:16.850Z. SHA-256 исходного локального протокола — 08fd1c111e4c0e1d5faf859d51e5b3e58f53bfd789cb05f59f3f34edee8ce204.

Redacted: yes
Limitations: Целевая повторная проверка при доработке реализации.
