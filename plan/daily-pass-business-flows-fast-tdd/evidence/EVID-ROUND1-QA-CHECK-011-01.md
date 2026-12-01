# EVID-ROUND1-QA-CHECK-011-01

Stage: 005
Task: TASK-006
Check: CHECK-011
Command: make dev-test-filter app=service filter=DailyChargeTest
Exit code: 0
Observed at: 2026-11-30T23:14:02Z
Gate: none
Verified manifest SHA-256: none

Expected: Отдельные процессы, повтор одного дня, граница UTC и разные абоненты дают максимум одну оплату на абонента и день с прежним ключом.

Observed: Tests:    4 passed (53 assertions) Запуск завершён 2026-11-30T23:13:53.501Z. SHA-256 исходного локального протокола — 61ba01020aee6d76b51a34cdba6441e397dff58f789d8c08187cd8be883cc366.

Redacted: yes
Limitations: Целевая повторная проверка при доработке реализации.
