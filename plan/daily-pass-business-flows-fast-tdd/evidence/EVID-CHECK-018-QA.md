# EVID-CHECK-018-QA

Stage: 004
Task: TASK-006
Check: CHECK-018
Command: make dev-test-filter app=service filter=CarrierConnectionTest
Exit code: 0
Observed at: 2026-11-30T22:46:53Z
Gate: none
Verified manifest SHA-256: none

Expected: Смена профиля и повтор старой demo Job исключают исходящий HTTP.

Observed: Tests:    11 passed (37 assertions) Хеш локального обезличиваемого протокола команды: 6bb6258175999aea7c9ebdc341e47db79d1a5e158ef799ce71c2ca037e7b30b3.

Redacted: yes
Limitations: Проверка охватывает указанную операцию и окружение.
