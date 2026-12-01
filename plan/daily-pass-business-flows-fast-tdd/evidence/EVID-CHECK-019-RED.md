# EVID-CHECK-019-RED

Stage: 002
Task: TASK-007
Check: CHECK-019
Command: make dev-foundation-check
Exit code: 2
Observed at: 2026-11-30T22:22:08Z
Gate: none
Verified manifest SHA-256: none

Expected: Холодный запуск, два приложения, реальные HTTP, worker, десятисекундный планировщик, возврат после сбоя, STOP, seed и рестарт сохраняют финансовые гарантии и приватность.

Observed: Оба HTTP-приложения поднялись. Проверка наличия процессов очереди и планировщика на чистом запуске завершилась с ошибкой. Хеш локального обезличиваемого протокола команды: bb11d768eaaca3465fe72d7a8848435da646f0cc0b4e7e6db4d82eba8cb2ddb8.

Redacted: yes
Limitations: Проверка охватывает указанную операцию и окружение.
