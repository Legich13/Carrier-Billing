# EVID-MOCK-JSON-SUBSCRIPTION-GREEN

Stage: 003
Task: TASK-005
Check: CHECK-007
Command: make dev-test-filter app=platform-mock filter=CarrierSubscriptionTest
Exit code: 0
Observed at: 2026-11-30T22:38:58Z
Gate: none
Verified manifest SHA-256: none

Expected: Обе операции подписки и callback §B используют wire-контракт, включая непрозрачного абонента.

Observed: Операторский псевдоним сохраняет байты, некорректный ввод получает 422. Три теста и 27 утверждений. Запуск завершён 2026-11-30T22:30:45.359Z. SHA-256 исходного локального протокола — bb9ee42b3ab3a3c778bbb095aaa0e56f38b377467375450ef13a0a84c1309eb1.

Redacted: yes
Limitations: Целевая повторная проверка при доработке реализации.
