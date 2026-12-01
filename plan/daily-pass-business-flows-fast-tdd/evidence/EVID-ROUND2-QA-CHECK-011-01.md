# EVID-ROUND2-QA-CHECK-011-01

Stage: 005
Task: TASK-006
Check: CHECK-011
Command: make dev-test-filter app=service filter=DailyChargeTest
Exit code: 0
Observed at: 2026-11-30T23:33:31Z
Gate: none
Verified manifest SHA-256: none

Expected: Отдельные процессы, повтор одного дня, граница UTC и разные абоненты дают максимум одну оплату на абонента и день с прежним ключом.

Observed: Tests:    4 passed (53 assertions) Запуск завершён 2026-11-30T23:33:12.394Z. SHA-256 исходного локального протокола — 0624473056c1e6252bc8dbbed7c52743a8057a69cd7f56ac9bbcac51467ca5ed.

Redacted: yes
Limitations: Целевая повторная проверка при доработке реализации.
