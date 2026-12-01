# EVID-ROUND1-RED-CHECK-013-01

Stage: 005
Task: TASK-006
Check: CHECK-013
Command: make dev-test-filter app=service filter=StopChargeRaceTest
Exit code: 2
Observed at: 2026-11-30T23:08:29Z
Gate: none
Verified manifest SHA-256: none

Expected: Детерминированы два порядка STOP и оплаты, после подтверждения отключения не начинается ни одной новой отправки.

Observed: Проверены повторный STOP при неопределённом согласии и потеря ответа отключения. Tests:    2 failed, 6 passed (106 assertions) Запуск завершён 2026-11-30T23:07:36.807Z. SHA-256 исходного локального протокола — 7db461cfab44d1eeddded50dd64decee342d3589dbe7562244ab894d3f31b774.

Redacted: yes
Limitations: Целевая повторная проверка при доработке реализации.
