# EVID-ROUND1-FINAL-QA-CHECK-011-01

Stage: 005
Task: TASK-006
Check: CHECK-011
Command: make dev-test-filter app=service filter=DailyChargeTest
Exit code: 0
Observed at: 2026-11-30T23:16:07Z
Gate: none
Verified manifest SHA-256: none

Expected: Отдельные процессы, повтор одного дня, граница UTC и разные абоненты дают максимум одну оплату на абонента и день с прежним ключом.

Observed: Tests:    4 passed (53 assertions) Запуск завершён 2026-11-30T23:15:23.631Z. SHA-256 исходного локального протокола — 602904ab000c66a2726f415843c8802d66e2b9abcb7977d637f6c8e81d76ffd8.

Redacted: yes
Limitations: Целевая повторная проверка при доработке реализации.
