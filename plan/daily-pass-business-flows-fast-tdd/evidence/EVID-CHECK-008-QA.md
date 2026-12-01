# EVID-CHECK-008-QA

Stage: 004
Task: TASK-005
Check: CHECK-008
Command: make dev-test-filter app=platform-mock filter=DatabaseSeederTest
Exit code: 0
Observed at: 2026-11-30T22:45:44Z
Gate: none
Verified manifest SHA-256: none

Expected: Инициализация mock сохраняет выбранный код ответа и журналы при повторном запуске.

Observed: Tests:    8 passed (35 assertions) Хеш локального обезличиваемого протокола команды: eeee075b8b284bb021503bc0cf03db711c724135d24c5dfa88e9a31a87de9348.

Redacted: yes
Limitations: Проверка охватывает указанную операцию и окружение.
