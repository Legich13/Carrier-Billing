# EVID-MOCK-HANDLER-LOCAL-RED

Stage: 005
Task: none
Check: none
Command: APP_ENV=local CARRIER_DRIVER=mock CARRIER_ADAPTER=assignment make dev-test-filter app=platform-mock filter=DirectDebitTest
Exit code: 2
Observed at: 2026-11-30T22:52:19Z
Gate: none
Verified manifest SHA-256: none

Expected: Проверка выполняется со всеми включёнными утверждениями и завершается успешно.

Observed: В локальном профиле обработчик SQL-ошибки передал в журнал маркер параметра. Пять соседних тестов прошли. SHA-256 локального вывода 9626a6d1031ff48fbe5bc99fe9540719771e7e4f9ac0df868f27fc2bf172fca9.

Redacted: yes
Limitations: Указанный профиль проверки и текущий набор входных файлов.
