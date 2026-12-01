# EVID-UTC-CUTOFF-TEST-WINDOW

Stage: 005
Task: none
Check: none
Command: sh /private/tmp/dp-utc-window-check.sh
Exit code: 0
Observed at: 2026-11-30T23:43:19Z
Gate: none
Verified manifest SHA-256: none

Expected: Проверка выполняется со всеми включёнными утверждениями и завершается успешно.

Observed: Проверены обе стороны ограниченного окна до полуночи: определение дня выполняется после ожидания, а каждый шаг ожидания не превышает 30 секунд. SHA-256 локального вывода 9d39c5f4a2c3966e55f02d613c5c29056de7dd5a3e69b4f419cb262172d50e48.

Redacted: yes
Limitations: Указанный профиль проверки и текущий набор входных файлов.
