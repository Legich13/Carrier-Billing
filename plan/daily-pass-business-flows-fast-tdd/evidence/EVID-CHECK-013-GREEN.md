# EVID-CHECK-013-GREEN

Stage: 003
Task: TASK-006
Check: CHECK-013
Command: make dev-test-filter app=service filter=StopChargeRaceTest
Exit code: 0
Observed at: 2026-11-30T22:38:10Z
Gate: none
Verified manifest SHA-256: none

Expected: Детерминированы два порядка STOP и оплаты, после подтверждения отключения не начинается ни одной новой отправки.

Observed: Tests:    6 passed (84 assertions) Хеш локального обезличиваемого протокола команды: 2e03f12628ecd2ef8dc0d296c6c7777e50f2509bbba09d813d1a81cd2db59ac3.

Redacted: yes
Limitations: Проверка охватывает указанную операцию и окружение.
