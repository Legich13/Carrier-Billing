# EVID-CHECK-019-QA

Stage: 004
Task: TASK-007
Check: CHECK-019
Command: make dev-foundation-check
Exit code: 0
Observed at: 2026-11-30T22:47:52Z
Gate: none
Verified manifest SHA-256: none

Expected: Холодный запуск, два приложения, реальные HTTP, worker, десятисекундный планировщик, возврат после сбоя, STOP, seed и рестарт сохраняют финансовые гарантии и приватность.

Observed: Повтор на чистом Compose прошёл. Проверены MT, MO, конкурентная регистрация, E1326/E1308, смерть worker после успешного дебета, E1337 на повторе и финансовая сверка. Очередь, журналы, повторные seed и тёплый запуск прежних образов проверены.

Redacted: yes
Limitations: Проверка охватывает указанную операцию и окружение.
