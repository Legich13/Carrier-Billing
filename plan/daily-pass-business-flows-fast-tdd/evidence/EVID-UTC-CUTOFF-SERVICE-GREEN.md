# EVID-UTC-CUTOFF-SERVICE-GREEN

Stage: 005
Task: TASK-006
Check: CHECK-012
Command: make dev-test-filter app=service filter=ChargeRetryTest
Exit code: 0
Observed at: 2026-11-30T23:42:30Z
Gate: none
Verified manifest SHA-256: none

Expected: Все пять кодов и неопределённый ответ имеют ограниченную политику и проверенный аудит; отсутствие подтверждения исключает квитанцию.

Observed: На рабочем исходнике 12 тестов и 156 утверждений прошли: просроченный повтор не отправляется, новая дата использует независимый UUID. Восстановленная изолированная копия также прошла. Запуск завершён 2026-11-30T23:41:43.293Z. SHA-256 исходного локального протокола — 6d50af017ab6d96b8a68998bc59cb6ab8bdb5e4b619ea53f5d490a7860a40bff.

Redacted: yes
Limitations: Целевая повторная проверка при доработке реализации.
