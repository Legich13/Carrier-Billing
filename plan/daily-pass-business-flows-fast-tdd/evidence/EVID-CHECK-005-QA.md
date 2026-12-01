# EVID-CHECK-005-QA

Stage: 004
Task: TASK-005
Check: CHECK-005
Command: make dev-test-filter app=platform-mock filter=DirectDebitTest
Exit code: 0
Observed at: 2026-11-30T22:45:33Z
Gate: none
Verified manifest SHA-256: none

Expected: Коды §E проверены; конкурирующие запросы и повтор после E1326 дают максимум один фактический дебет, некорректная сумма и реквизиты отклонены.

Observed: Tests:    6 passed (57 assertions) Хеш локального обезличиваемого протокола команды: d3a4036dfeaac47e59cc8ee755915c809f10c5a78975f8dd1fb3d4c944f344b7.

Redacted: yes
Limitations: Проверка охватывает указанную операцию и окружение.
