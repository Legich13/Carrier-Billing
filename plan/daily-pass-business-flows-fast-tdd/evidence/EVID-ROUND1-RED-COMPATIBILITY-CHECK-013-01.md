# EVID-ROUND1-RED-COMPATIBILITY-CHECK-013-01

Stage: 005
Task: TASK-006
Check: CHECK-013
Command: make dev-test-filter app=service filter=StopChargeRaceTest
Exit code: 2
Observed at: 2026-11-30T23:13:03Z
Gate: none
Verified manifest SHA-256: none

Expected: Детерминированы два порядка STOP и оплаты, после подтверждения отключения не начинается ни одной новой отправки.

Observed: Проверены повторный STOP при неопределённом согласии и потеря ответа отключения. Tests:    1 failed, 9 passed (174 assertions) Запуск завершён 2026-11-30T23:12:24.044Z. SHA-256 исходного локального протокола — b17d8b8f4fc2d7eca2505064c5a4b4c580eb416ff2371a83dad25704b94f19e8.

Redacted: yes
Limitations: Целевая повторная проверка при доработке реализации.
