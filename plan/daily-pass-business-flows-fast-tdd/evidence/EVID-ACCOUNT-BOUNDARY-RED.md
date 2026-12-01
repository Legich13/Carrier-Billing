# EVID-ACCOUNT-BOUNDARY-RED

Stage: 003
Task: TASK-005
Check: CHECK-005
Command: make dev-test-filter app=platform-mock filter=DirectDebitTest
Exit code: 2
Observed at: 2026-11-30T22:34:40Z
Gate: none
Verified manifest SHA-256: none

Expected: Коды §E проверены; конкурирующие запросы и повтор после E1326 дают максимум один фактический дебет, некорректная сумма и реквизиты отклонены.

Observed: Одинаковый клиентский ключ разных аккаунтов вернул ложный дубликат. Запуск завершён 2026-11-30T22:27:26.070Z. SHA-256 исходного локального протокола — 01d8eaa2be5b72b14d510f4d55dea261b98f0f5ba9a4c8f74c8f0cb6c94f87b0.

Redacted: yes
Limitations: Целевая повторная проверка при доработке реализации.
