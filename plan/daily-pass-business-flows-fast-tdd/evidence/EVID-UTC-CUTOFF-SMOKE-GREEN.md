# EVID-UTC-CUTOFF-SMOKE-GREEN

Stage: 005
Task: TASK-007
Check: CHECK-019
Command: make dev-foundation-check
Exit code: 0
Observed at: 2026-11-30T23:44:05Z
Gate: none
Verified manifest SHA-256: none

Expected: Холодный запуск, два приложения, реальные HTTP, worker, десятисекундный планировщик, возврат после сбоя, STOP, seed и рестарт сохраняют финансовые гарантии и приватность.

Observed: Исправленный тест на чистом стеке подтвердил expired при одной попытке E1326 и suspended при E1308, точные коды и отсутствие referenceId. Выполнены восстановление после SIGKILL, физические дебеты и рестарты. Запуск завершён 2026-11-30T23:43:47.810Z. SHA-256 исходного локального протокола — 082321cf98d72deff1402ebcb9f1a1789b4f1caa01e0cf504a8ea5bc524d9877.

Redacted: yes
Limitations: Целевая повторная проверка при доработке реализации.
