# EVID-STOP-MUTATION-RED

Stage: 004
Task: TASK-006
Check: CHECK-013
Command: make dev-test-filter app=service filter=StopChargeRaceTest
Exit code: 2
Observed at: 2026-11-30T22:44:49Z
Gate: none
Verified manifest SHA-256: none

Expected: Детерминированы два порядка STOP и оплаты, после подтверждения отключения не начинается ни одной новой отправки.

Observed: В одноразовой копии отключена session-блокировка абонента. Проверка обнаружила, что STOP вернулся до разрешения удерживаемого дебета. Пять соседних сценариев прошли. Запуск завершён 2026-11-30T22:43:07.122Z. SHA-256 исходного локального протокола — 553249c8038be0b3f03450e728a431846597ca632144bfa4023010da4e11f151.

Redacted: yes
Limitations: Целевая повторная проверка при доработке реализации.
