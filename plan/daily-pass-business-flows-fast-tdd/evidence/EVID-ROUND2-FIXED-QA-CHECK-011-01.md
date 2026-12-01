# EVID-ROUND2-FIXED-QA-CHECK-011-01

Stage: 005
Task: TASK-006
Check: CHECK-011
Command: make dev-test-filter app=service filter=DailyChargeTest
Exit code: 0
Observed at: 2026-11-30T23:34:06Z
Gate: none
Verified manifest SHA-256: none

Expected: Отдельные процессы, повтор одного дня, граница UTC и разные абоненты дают максимум одну оплату на абонента и день с прежним ключом.

Observed: Tests:    4 passed (53 assertions) Запуск завершён 2026-11-30T23:33:57.272Z. SHA-256 исходного локального протокола — f1e87934499de6a249f78a80d871ff9bb51718e4e3adaa8a0517ba9f2b99ffc5.

Redacted: yes
Limitations: Целевая повторная проверка при доработке реализации.
