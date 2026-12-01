# EVID-CHECK-011-QA

Stage: 004
Task: TASK-006
Check: CHECK-011
Command: make dev-test-filter app=service filter=DailyChargeTest
Exit code: 0
Observed at: 2026-11-30T22:46:36Z
Gate: none
Verified manifest SHA-256: none

Expected: Отдельные процессы, повтор одного дня, граница UTC и разные абоненты дают максимум одну оплату на абонента и день с прежним ключом.

Observed: Tests:    4 passed (53 assertions) Хеш локального обезличиваемого протокола команды: d5dffd28a95b9bd72ba259af8aad859e104af39c3e25d07a17aada089a19ee71.

Redacted: yes
Limitations: Проверка охватывает указанную операцию и окружение.
