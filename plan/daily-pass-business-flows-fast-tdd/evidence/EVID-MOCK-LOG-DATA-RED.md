# EVID-MOCK-LOG-DATA-RED

Stage: 003
Task: TASK-005
Check: CHECK-005
Command: make dev-test-filter app=platform-mock filter=DirectDebitTest
Exit code: 2
Observed at: 2026-11-30T22:34:41Z
Gate: none
Verified manifest SHA-256: none

Expected: Коды §E проверены; конкурирующие запросы и повтор после E1326 дают максимум один фактический дебет, некорректная сумма и реквизиты отклонены.

Observed: Исключение базы содержало тестовый маркер. Доказательство исключает сам маркер и привязанные значения. Запуск завершён 2026-11-30T22:33:04.002Z. SHA-256 исходного локального протокола — 995841bd7fa042333bfedf19549a5bd1eba190f34312c5ee05e2c09abb7e441b.

Redacted: yes
Limitations: Целевая повторная проверка при доработке реализации.
