# EVID-UTC-CUTOFF-MUTATION-RED

Stage: 005
Task: TASK-006
Check: CHECK-012
Command: make dev-test-filter app=service filter=ChargeRetryTest
Exit code: 2
Observed at: 2026-11-30T23:42:30Z
Gate: none
Verified manifest SHA-256: none

Expected: Все пять кодов и неопределённый ответ имеют ограниченную политику и проверенный аудит; отсутствие подтверждения исключает квитанцию.

Observed: В отдельной копии отключены две проверки расчётного дня. Нужные три проверки упали на переносе повтора и отправке старой задачи после полуночи; общий продукт не менялся. Запуск завершён 2026-11-30T23:41:52.296Z. SHA-256 исходного локального протокола — ec2073983752d721bd6ccfee84eea40e35e8922585867327d2a8cfad00805c30.

Redacted: yes
Limitations: Целевая повторная проверка при доработке реализации.
