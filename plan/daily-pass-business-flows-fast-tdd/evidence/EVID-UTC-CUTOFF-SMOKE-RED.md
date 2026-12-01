# EVID-UTC-CUTOFF-SMOKE-RED

Stage: 005
Task: TASK-007
Check: CHECK-019
Command: make dev-foundation-check
Exit code: 2
Observed at: 2026-11-30T23:40:34Z
Gate: none
Verified manifest SHA-256: none

Expected: Холодный запуск, два приложения, реальные HTTP, worker, десятисекундный планировщик, возврат после сбоя, STOP, seed и рестарт сохраняют финансовые гарантии и приватность.

Observed: Чистый запуск подтвердил конкретный отказ теста: после 23:30 UTC ожидался retry, сервис зафиксировал expired, одну попытку и E1326. Предусмотренная тарифом задержка вывела бы повтор за конец расчётного дня. Запуск завершён 2026-11-30T23:40:08.090Z. SHA-256 исходного локального протокола — 6d5e33191526100a341f4cfd1f3c979e1e860a569f60c9e494aa955b91e9e78a.

Redacted: yes
Limitations: Целевая повторная проверка при доработке реализации.
