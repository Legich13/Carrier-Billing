# EVID-CHECK-005-RED

Stage: 002
Task: TASK-005
Check: CHECK-005
Command: make dev-test-filter app=platform-mock filter=DirectDebitTest
Exit code: 2
Observed at: 2026-11-30T22:21:40Z
Gate: none
Verified manifest SHA-256: none

Expected: Коды §E проверены; конкурирующие запросы и повтор после E1326 дают максимум один фактический дебет, некорректная сумма и реквизиты отклонены.

Observed: POST /caas/direct/debit: ожидается HTTP 200 и S1000, получен 404; пара независимых запросов вернула 404, 404 вместо S1000/E1337. Хеш локального обезличиваемого протокола команды: 8652885836e475ca54133b2a59582f5af37e11c530f1e97bdd12d79c85befc12.

Redacted: yes
Limitations: Проверка охватывает указанную операцию и окружение.
