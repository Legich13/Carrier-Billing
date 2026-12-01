# EVID-CHECK-009-RED

Stage: 002
Task: TASK-006
Check: CHECK-009
Command: make dev-test-filter app=service filter=OptInTest
Exit code: 2
Observed at: 2026-11-30T22:22:10Z
Gate: none
Verified manifest SHA-256: none

Expected: Параллельные запросы создают одну регистрацию и одно уведомление, ошибки и MSISDN проверены.

Observed: Публичная операция из сценария ещё отсутствует. Expected response status code [422] but received 404. Хеш локального обезличиваемого протокола команды: 2c6df9bffbb58a1707658ee05d4070151be93e888c4150ff6a2c52ed9f8ba028.

Redacted: yes
Limitations: Проверка охватывает указанную операцию и окружение.
