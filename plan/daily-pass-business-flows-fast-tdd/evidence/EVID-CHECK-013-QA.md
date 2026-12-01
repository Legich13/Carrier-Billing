# EVID-CHECK-013-QA

Stage: 004
Task: TASK-006
Check: CHECK-013
Command: make dev-test-filter app=service filter=StopChargeRaceTest
Exit code: 0
Observed at: 2026-11-30T22:46:42Z
Gate: none
Verified manifest SHA-256: none

Expected: Детерминированы два порядка STOP и оплаты, после подтверждения отключения не начинается ни одной новой отправки.

Observed: Tests:    6 passed (87 assertions) Хеш локального обезличиваемого протокола команды: 78808b69e879b7e03fdf17f63d8bf5ba1341a99baf50c3e5e5a41d37e28b6689.

Redacted: yes
Limitations: Проверка охватывает указанную операцию и окружение.
