# EVID-ROUND2-FIXED-QA-CHECK-013-01

Stage: 005
Task: TASK-006
Check: CHECK-013
Command: make dev-test-filter app=service filter=StopChargeRaceTest
Exit code: 0
Observed at: 2026-11-30T23:34:06Z
Gate: none
Verified manifest SHA-256: none

Expected: Детерминированы два порядка STOP и оплаты, после подтверждения отключения не начинается ни одной новой отправки.

Observed: Проверены повторный STOP при неопределённом согласии и потеря ответа отключения. Tests:    10 passed (180 assertions) Запуск завершён 2026-11-30T23:33:52.369Z. SHA-256 исходного локального протокола — 468691add9abe2934cea93c076a9404adbdbd2e815a6f3b597a0afe86d57e7d8.

Redacted: yes
Limitations: Целевая повторная проверка при доработке реализации.
