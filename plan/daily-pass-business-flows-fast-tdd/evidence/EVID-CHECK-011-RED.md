# EVID-CHECK-011-RED

Stage: 002
Task: TASK-006
Check: CHECK-011
Command: make dev-test-filter app=service filter=DailyChargeTest
Exit code: 2
Observed at: 2026-11-30T22:22:14Z
Gate: none
Verified manifest SHA-256: none

Expected: Отдельные процессы, повтор одного дня, граница UTC и разные абоненты дают максимум одну оплату на абонента и день с прежним ключом.

Observed: Публичная операция из сценария ещё отсутствует. Expected response status code [200] but received 404. Хеш локального обезличиваемого протокола команды: a0c1b4b1f3621936380d22e9794ef3bd388fe121150d45975dbae32168aced76.

Redacted: yes
Limitations: Проверка охватывает указанную операцию и окружение.
