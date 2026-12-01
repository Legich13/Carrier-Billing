# EVID-CHECK-017-RED

Stage: 002
Task: TASK-006
Check: CHECK-017
Command: make dev-test-filter app=service filter=DatabaseSeederTest
Exit code: 2
Observed at: 2026-11-30T22:22:25Z
Gate: none
Verified manifest SHA-256: none

Expected: Повторный seed сохраняет финансовый исход и отключение.

Observed: В PostgreSQL приложения отсутствует предметная таблица subscribers, условие теста оказалось ложным. Хеш локального обезличиваемого протокола команды: 91b6e0ec0ed5ac4fb1750d39126d8bb96efd35e3fff67d9eb799846d6b59b074.

Redacted: yes
Limitations: Проверка охватывает указанную операцию и окружение.
