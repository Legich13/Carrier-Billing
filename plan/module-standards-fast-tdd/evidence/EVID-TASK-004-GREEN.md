# EVID-TASK-004-GREEN

Stage: 003
Task: TASK-004
Check: CHECK-004
Command: make dev-test-filter app=service filter='CarrierConnectionTest|DatabaseSeederTest'
Exit code: 0
Observed at: 2026-11-30T21:41:24Z
Gate: none
Verified manifest SHA-256: none

Expected: Один потребитель получает нормализованный результат разных протоколов; настройки профилей и двойной seed безопасны.

Observed: 17 тестов service прошли той же командой. Проверены два формата HTTP, выбор реализации через контейнер, конфигурация и повтор seed.

Redacted: yes
Limitations: область текущего этапа.
