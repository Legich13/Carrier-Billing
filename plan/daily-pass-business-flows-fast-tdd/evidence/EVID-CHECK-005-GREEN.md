# EVID-CHECK-005-GREEN

Stage: 003
Task: TASK-005
Check: CHECK-005
Command: make dev-test-filter app=platform-mock filter=DirectDebitTest
Exit code: 0
Observed at: 2026-11-30T22:28:06Z
Gate: none
Verified manifest SHA-256: none

Expected: Коды §E проверены; конкурирующие запросы и повтор после E1326 дают максимум один фактический дебет, некорректная сумма и реквизиты отклонены.

Observed: Tests:    4 passed (50 assertions) Для одного ключа двух аккаунтов прежняя реализация дала E1337 при ожидаемом S1000. Составной индекс сохраняет оба независимых платежа. Хеш локального обезличиваемого протокола команды: 11398c86268d3de97cff7d020eb64622e2a4e5146a7cf03f00208b16b2241dbd.

Redacted: yes
Limitations: Проверка охватывает указанную операцию и окружение.
