# EVID-UTC-CUTOFF-DAILY-QA

Stage: 005
Task: TASK-006
Check: CHECK-011
Command: make dev-test-filter app=service filter=DailyChargeTest
Exit code: 0
Observed at: 2026-11-30T23:42:30Z
Gate: none
Verified manifest SHA-256: none

Expected: Отдельные процессы, повтор одного дня, граница UTC и разные абоненты дают максимум одну оплату на абонента и день с прежним ключом.

Observed: Соседние суточные сценарии прошли: 4 теста, 53 утверждения. Запуск завершён 2026-11-30T23:41:47.593Z. SHA-256 исходного локального протокола — a4f9e6589d0c1afb767316bf727c1f78eeb841e1e2cc2ed944a94f9ef09b3469.

Redacted: yes
Limitations: Целевая повторная проверка при доработке реализации.
