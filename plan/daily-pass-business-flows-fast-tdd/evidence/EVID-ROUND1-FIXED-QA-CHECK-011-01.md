# EVID-ROUND1-FIXED-QA-CHECK-011-01

Stage: 005
Task: TASK-006
Check: CHECK-011
Command: make dev-test-filter app=service filter=DailyChargeTest
Exit code: 0
Observed at: 2026-11-30T23:16:54Z
Gate: none
Verified manifest SHA-256: none

Expected: Отдельные процессы, повтор одного дня, граница UTC и разные абоненты дают максимум одну оплату на абонента и день с прежним ключом.

Observed: Tests:    4 passed (53 assertions) Запуск завершён 2026-11-30T23:16:29.691Z. SHA-256 исходного локального протокола — c87b74bde5ad747b8008598940f2867afd50d8d79c2e9ebaf0c01ac380ca0a36.

Redacted: yes
Limitations: Целевая повторная проверка при доработке реализации.
