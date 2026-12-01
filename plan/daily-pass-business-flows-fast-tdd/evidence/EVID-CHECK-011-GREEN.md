# EVID-CHECK-011-GREEN

Stage: 003
Task: TASK-006
Check: CHECK-011
Command: make dev-test-filter app=service filter=DailyChargeTest
Exit code: 0
Observed at: 2026-11-30T22:38:04Z
Gate: none
Verified manifest SHA-256: none

Expected: Отдельные процессы, повтор одного дня, граница UTC и разные абоненты дают максимум одну оплату на абонента и день с прежним ключом.

Observed: Tests:    4 passed (53 assertions) Хеш локального обезличиваемого протокола команды: e482ba7ab82e41ac22ca5c8413fde6381deaf722ae96315bb144f306bad8402a.

Redacted: yes
Limitations: Проверка охватывает указанную операцию и окружение.
