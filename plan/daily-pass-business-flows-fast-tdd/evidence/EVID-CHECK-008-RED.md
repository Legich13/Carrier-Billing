# EVID-CHECK-008-RED

Stage: 002
Task: TASK-005
Check: CHECK-008
Command: make dev-test-filter app=platform-mock filter=DatabaseSeederTest
Exit code: 2
Observed at: 2026-11-30T22:22:10Z
Gate: none
Verified manifest SHA-256: none

Expected: Инициализация mock сохраняет выбранный код ответа и журналы при повторном запуске.

Observed: После db:seed обязательная настройка оператора отсутствует: ожидается true, получено false. Хеш локального обезличиваемого протокола команды: a724df85a67344ca4e7ae89cf458ba7ae33b28f86122f0d93e3ee6ea786d7699.

Redacted: yes
Limitations: Проверка охватывает указанную операцию и окружение.
