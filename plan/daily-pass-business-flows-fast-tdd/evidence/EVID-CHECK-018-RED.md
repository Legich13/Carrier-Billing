# EVID-CHECK-018-RED

Stage: 002
Task: TASK-006
Check: CHECK-018
Command: make dev-test-filter app=service filter=CarrierConnectionTest
Exit code: 2
Observed at: 2026-11-30T22:22:27Z
Gate: none
Verified manifest SHA-256: none

Expected: Смена профиля и повтор старой demo Job исключают исходящий HTTP.

Observed: В PostgreSQL приложения отсутствует предметная таблица subscribers, условие теста оказалось ложным. Хеш локального обезличиваемого протокола команды: 8749a842a11789129a492b170c64cf8e79e318fa5cdd37b41efbe5d82a4619dd.

Redacted: yes
Limitations: Проверка охватывает указанную операцию и окружение.
