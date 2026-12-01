# EVID-CHECK-012-RED

Stage: 002
Task: TASK-006
Check: CHECK-012
Command: make dev-test-filter app=service filter=ChargeRetryTest
Exit code: 2
Observed at: 2026-11-30T22:22:16Z
Gate: none
Verified manifest SHA-256: none

Expected: Все пять кодов и неопределённый ответ имеют ограниченную политику и проверенный аудит; отсутствие подтверждения исключает квитанцию.

Observed: Публичная операция из сценария ещё отсутствует. Expected response status code [200] but received 404. Хеш локального обезличиваемого протокола команды: 479638bed5c1c4921f4fe9678c0c7c381d1eaffc152665f117b64a03ceb2d2c9.

Redacted: yes
Limitations: Проверка охватывает указанную операцию и окружение.
