# EVID-MOCK-JSON-SUBSCRIPTION-RED

Stage: 003
Task: TASK-005
Check: CHECK-007
Command: make dev-test-filter app=platform-mock filter=CarrierSubscriptionTest
Exit code: 2
Observed at: 2026-11-30T22:34:41Z
Gate: none
Verified manifest SHA-256: none

Expected: Обе операции подписки и callback §B используют wire-контракт, включая непрозрачного абонента.

Observed: Некорректная операторская идентичность была принята до исправления. Запуск завершён 2026-11-30T22:30:00.596Z. SHA-256 исходного локального протокола — 37d6135662a7765991093002df8391582c3df334f044ef65d48a412de9756cdd.

Redacted: yes
Limitations: Целевая повторная проверка при доработке реализации.
