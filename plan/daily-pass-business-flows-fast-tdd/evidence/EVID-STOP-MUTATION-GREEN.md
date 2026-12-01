# EVID-STOP-MUTATION-GREEN

Stage: 004
Task: TASK-006
Check: CHECK-013
Command: make dev-test-filter app=service filter=StopChargeRaceTest
Exit code: 0
Observed at: 2026-11-30T22:44:49Z
Gate: none
Verified manifest SHA-256: none

Expected: Детерминированы два порядка STOP и оплаты, после подтверждения отключения не начинается ни одной новой отправки.

Observed: В отдельной БД восстановление блокировки дало шесть успешных сценариев и 87 утверждений той же командой. Запуск завершён 2026-11-30T22:43:17.551Z. SHA-256 исходного локального протокола — c5b88067d672b2d3fa46163a68dedd5cd5178836ef8d22d4aecc11eeb589c411.

Redacted: yes
Limitations: Целевая повторная проверка при доработке реализации.
