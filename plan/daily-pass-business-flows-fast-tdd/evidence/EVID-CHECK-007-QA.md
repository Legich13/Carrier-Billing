# EVID-CHECK-007-QA

Stage: 004
Task: TASK-005
Check: CHECK-007
Command: make dev-test-filter app=platform-mock filter=CarrierSubscriptionTest
Exit code: 0
Observed at: 2026-11-30T22:45:42Z
Gate: none
Verified manifest SHA-256: none

Expected: Обе операции подписки и callback §B используют wire-контракт, включая непрозрачного абонента.

Observed: Tests:    3 passed (27 assertions) Хеш локального обезличиваемого протокола команды: b12ce0008528a6ee8ea2e35a46125347a440e29599e7f3998c2230e59aa3c237.

Redacted: yes
Limitations: Проверка охватывает указанную операцию и окружение.
