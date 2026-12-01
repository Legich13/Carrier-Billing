# EVID-CHECK-018-GREEN

Stage: 003
Task: TASK-006
Check: CHECK-018
Command: make dev-test-filter app=service filter=CarrierConnectionTest
Exit code: 0
Observed at: 2026-11-30T22:38:27Z
Gate: none
Verified manifest SHA-256: none

Expected: Смена профиля и повтор старой demo Job исключают исходящий HTTP.

Observed: Tests:    11 passed (37 assertions) Хеш локального обезличиваемого протокола команды: 334731f6b4b7ddc05a250f11dc05b0177332f8186d9af3b6b23f40e10c95690a.

Redacted: yes
Limitations: Проверка охватывает указанную операцию и окружение.
