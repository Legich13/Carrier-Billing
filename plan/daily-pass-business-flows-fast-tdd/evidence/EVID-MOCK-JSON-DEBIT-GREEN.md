# EVID-MOCK-JSON-DEBIT-GREEN

Stage: 003
Task: TASK-005
Check: CHECK-005
Command: make dev-test-filter app=platform-mock filter=DirectDebitTest
Exit code: 0
Observed at: 2026-11-30T22:38:58Z
Gate: none
Verified manifest SHA-256: none

Expected: Коды §E проверены; конкурирующие запросы и повтор после E1326 дают максимум один фактический дебет, некорректная сумма и реквизиты отклонены.

Observed: Поля из строки запроса исключены из расчёта, исполнимый дебет из корректного JSON сохранён один раз. Запуск завершён 2026-11-30T22:30:31.131Z. SHA-256 исходного локального протокола — 0179a305fec9b4934266402688526bdd78d96002ef9825951502f08adb36de51.

Redacted: yes
Limitations: Целевая повторная проверка при доработке реализации.
