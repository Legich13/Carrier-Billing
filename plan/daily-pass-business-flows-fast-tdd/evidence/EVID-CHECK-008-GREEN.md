# EVID-CHECK-008-GREEN

Stage: 003
Task: TASK-005
Check: CHECK-008
Command: make dev-test-filter app=platform-mock filter=DatabaseSeederTest
Exit code: 0
Observed at: 2026-11-30T22:28:12Z
Gate: none
Verified manifest SHA-256: none

Expected: Инициализация mock сохраняет выбранный код ответа и журналы при повторном запуске.

Observed: Tests:    8 passed (35 assertions) Хеш локального обезличиваемого протокола команды: b42c6add5faf85202969ef0a5501760146379495d5cd055b23d951b73f53f2a9.

Redacted: yes
Limitations: Проверка охватывает указанную операцию и окружение.
