# EVID-CHECK-013-RED

Stage: 002
Task: TASK-006
Check: CHECK-013
Command: make dev-test-filter app=service filter=StopChargeRaceTest
Exit code: 2
Observed at: 2026-11-30T22:22:18Z
Gate: none
Verified manifest SHA-256: none

Expected: Детерминированы два порядка STOP и оплаты, после подтверждения отключения не начинается ни одной новой отправки.

Observed: Публичная операция из сценария ещё отсутствует. Expected response status code [200] but received 404. Хеш локального обезличиваемого протокола команды: a23eb06132ae19546f65650d0085fe63c74f23b73aa83a6b9626549f044c0545.

Redacted: yes
Limitations: Проверка охватывает указанную операцию и окружение.
