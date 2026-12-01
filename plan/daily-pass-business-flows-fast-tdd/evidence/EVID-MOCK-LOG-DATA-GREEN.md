# EVID-MOCK-LOG-DATA-GREEN

Stage: 003
Task: TASK-005
Check: CHECK-005
Command: make dev-test-filter app=platform-mock filter=DirectDebitTest
Exit code: 0
Observed at: 2026-11-30T22:34:41Z
Gate: none
Verified manifest SHA-256: none

Expected: Коды §E проверены; конкурирующие запросы и повтор после E1326 дают максимум один фактический дебет, некорректная сумма и реквизиты отклонены.

Observed: Все шесть тестов и 57 утверждений прошли, исключение содержит разрешённую категорию. Запуск завершён 2026-11-30T22:34:04.594Z. SHA-256 исходного локального протокола — cd67abbf116bba34bd19345d13cb4e37b0d7e5892c4671f95f4affdebaadf20f.

Redacted: yes
Limitations: Целевая повторная проверка при доработке реализации.
