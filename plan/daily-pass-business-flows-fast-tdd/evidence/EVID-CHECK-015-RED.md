# EVID-CHECK-015-RED

Stage: 002
Task: TASK-006
Check: CHECK-015
Command: make dev-test-filter app=service filter=BillingAuditTest
Exit code: 2
Observed at: 2026-11-30T22:22:21Z
Gate: none
Verified manifest SHA-256: none

Expected: Аудит по абоненту и дню объясняет исход, историю попыток и ссылки.

Observed: Публичная операция из сценария ещё отсутствует. Expected response status code [200] but received 404. Хеш локального обезличиваемого протокола команды: 7e85b48c7c93b86c3eaf24976ec3bd7f066e66da53e4f343db5282a2a74a47dc.

Redacted: yes
Limitations: Проверка охватывает указанную операцию и окружение.
