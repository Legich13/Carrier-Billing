# EVID-MOCK-HANDLER-LOCAL-GREEN

Stage: 005
Task: none
Check: none
Command: APP_ENV=local CARRIER_DRIVER=mock CARRIER_ADAPTER=assignment make dev-test-filter app=platform-mock filter=DirectDebitTest
Exit code: 0
Observed at: 2026-11-30T22:54:25Z
Gate: none
Verified manifest SHA-256: none

Expected: Проверка выполняется со всеми включёнными утверждениями и завершается успешно.

Observed: Шесть тестов и 57 утверждений прошли с активным обработчиком исключений локального профиля. SHA-256 локального вывода 8eadbe84e9c7230fdd45f939a3e7c18013e1be99fe4f032e946e4ce4a0ccd99f.

Redacted: yes
Limitations: Указанный профиль проверки и текущий набор входных файлов.
