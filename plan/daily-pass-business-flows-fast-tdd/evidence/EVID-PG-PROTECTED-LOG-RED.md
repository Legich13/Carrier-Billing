# EVID-PG-PROTECTED-LOG-RED

Stage: 003
Task: TASK-007
Check: CHECK-019
Command: make dev-foundation-check
Exit code: 2
Observed at: 2026-11-30T22:35:39Z
Gate: none
Verified manifest SHA-256: none

Expected: Холодный запуск, два приложения, реальные HTTP, worker, десятисекундный планировщик, возврат после сбоя, STOP, seed и рестарт сохраняют финансовые гарантии и приватность.

Observed: Два одновременных opt-in вернули активную подписку, но в журналах Compose обнаружен обезличиваемый маркер приложения. Запуск завершён 2026-11-30T22:34:39.822Z. SHA-256 исходного локального протокола — 175daa3c73d4763b2b48d23d91232475d9a7313ce4224108353b9eb032d1f4a2.

Redacted: yes
Limitations: Целевая повторная проверка при доработке реализации.
