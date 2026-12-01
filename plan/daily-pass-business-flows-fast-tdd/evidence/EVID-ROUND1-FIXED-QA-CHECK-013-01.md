# EVID-ROUND1-FIXED-QA-CHECK-013-01

Stage: 005
Task: TASK-006
Check: CHECK-013
Command: make dev-test-filter app=service filter=StopChargeRaceTest
Exit code: 0
Observed at: 2026-11-30T23:16:54Z
Gate: none
Verified manifest SHA-256: none

Expected: Детерминированы два порядка STOP и оплаты, после подтверждения отключения не начинается ни одной новой отправки.

Observed: Проверены повторный STOP при неопределённом согласии и потеря ответа отключения. Tests:    10 passed (180 assertions) Запуск завершён 2026-11-30T23:16:35.076Z. SHA-256 исходного локального протокола — c2ab33fd62eaf43dc2fe36a1ea9a3e777c43143f65fb9309961d6f50cec17ec4.

Redacted: yes
Limitations: Целевая повторная проверка при доработке реализации.
