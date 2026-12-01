# EVID-TASK-004-QA

Stage: 004
Task: TASK-004
Check: CHECK-004
Command: make dev-test-filter app=service filter='CarrierConnectionTest|DatabaseSeederTest'
Exit code: 0
Observed at: 2026-11-30T21:45:13Z
Gate: none
Verified manifest SHA-256: none

Expected: Один потребитель получает нормализованный результат разных протоколов; настройки профилей и двойной seed безопасны.

Observed: Финальный повтор после рефакторинга: 17 passed / 56 assertions service и 7 / 24 platform-mock; смена alias и подмена через instance проверены, HTTP у подмены не вызван. PHPStan max service прошёл.

Redacted: yes
Limitations: область текущего этапа.
