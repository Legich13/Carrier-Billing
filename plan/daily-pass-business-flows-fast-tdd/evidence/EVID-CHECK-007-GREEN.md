# EVID-CHECK-007-GREEN

Stage: 003
Task: TASK-005
Check: CHECK-007
Command: make dev-test-filter app=platform-mock filter=CarrierSubscriptionTest
Exit code: 0
Observed at: 2026-11-30T22:28:10Z
Gate: none
Verified manifest SHA-256: none

Expected: Обе операции подписки и callback §B используют wire-контракт, включая непрозрачного абонента.

Observed: Tests:    2 passed (23 assertions) Хеш локального обезличиваемого протокола команды: acc8e314929ba6b36f9a1c39446a359a59eab99576d51bde18381a32a311f5b0.

Redacted: yes
Limitations: Проверка охватывает указанную операцию и окружение.
