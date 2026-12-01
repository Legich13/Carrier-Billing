# EVID-CHECK-007-RED

Stage: 002
Task: TASK-005
Check: CHECK-007
Command: make dev-test-filter app=platform-mock filter=CarrierSubscriptionTest
Exit code: 2
Observed at: 2026-11-30T22:21:44Z
Gate: none
Verified manifest SHA-256: none

Expected: Обе операции подписки и callback §B используют wire-контракт, включая непрозрачного абонента.

Observed: POST /subscription/send: ожидался HTTP 200, получен 404; mock:notify ещё не зарегистрирована. Хеш локального обезличиваемого протокола команды: 27d236172e7b94a5f5bb546b7134e649ef1a9f3d391672aede3d32b647477b47.

Redacted: yes
Limitations: Проверка охватывает указанную операцию и окружение.
