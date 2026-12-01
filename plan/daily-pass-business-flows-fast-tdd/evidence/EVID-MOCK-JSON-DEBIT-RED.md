# EVID-MOCK-JSON-DEBIT-RED

Stage: 003
Task: TASK-005
Check: CHECK-005
Command: make dev-test-filter app=platform-mock filter=DirectDebitTest
Exit code: 2
Observed at: 2026-11-30T22:34:40Z
Gate: none
Verified manifest SHA-256: none

Expected: Коды §E проверены; конкурирующие запросы и повтор после E1326 дают максимум один фактический дебет, некорректная сумма и реквизиты отклонены.

Observed: Сумма из URL принималась вместо обязательного поля JSON. Запуск завершён 2026-11-30T22:29:53.766Z. SHA-256 исходного локального протокола — 9cc82feef6f4e5c7b0fbbacf8fbd09146b36068aa473f4c42c91bc20c7e23c9d.

Redacted: yes
Limitations: Целевая повторная проверка при доработке реализации.
