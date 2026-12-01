# EVID-GATE-RECHECK-ARCH-RED

Stage: 005
Task: none
Check: none
Command: make dev-arch-check
Gate: none
Verified manifest SHA-256: none
Exit code: 2
Observed at: 2026-11-30T21:57:58Z
Expected: воспроизвести замечание и проверить его устранение.
Observed: Из 21 проверок 5 упали по ожидаемой причине: системный контроллер обошёл ограничения на выборку из предметной таблицы, удаление данных, возврат Query Builder, Redis GET и выбор профиля. 16 проверок прошли.

Redacted: yes
Limitations: точечная проверка в рамках повторной приёмки.
