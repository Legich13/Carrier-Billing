# EVID-TASK-004-RED

Stage: 002
Task: TASK-004
Check: CHECK-004
Command: make dev-test-filter app=service filter='CarrierConnectionTest|DatabaseSeederTest'
Exit code: 2
Observed at: 2026-11-30T21:37:56Z
Gate: none
Verified manifest SHA-256: none

Expected: Один потребитель получает нормализованный результат разных протоколов; настройки профилей и двойной seed безопасны.

Observed: 17 тестов service завершились ошибкой: контракт CarrierConnection не зарегистрирован, DatabaseSeeder отсутствует. Отдельно в mock упали семь тестов с отсутствующим сидером.

Redacted: yes
Limitations: область текущего этапа.
