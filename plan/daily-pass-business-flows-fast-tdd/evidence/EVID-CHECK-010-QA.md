# EVID-CHECK-010-QA

Stage: 004
Task: TASK-006
Check: CHECK-010
Command: make dev-test-filter app=service filter=SubscriptionNotificationTest
Exit code: 0
Observed at: 2026-11-30T22:46:34Z
Gate: none
Verified manifest SHA-256: none

Expected: Повтор, устаревшее событие и непрозрачный alias не создают посторонней оплаты и не отменяют STOP.

Observed: Tests:    4 passed (39 assertions) Хеш локального обезличиваемого протокола команды: 2c80ff337daf4e0350124648775027f27f5660e6bedd803c0f9528a044a28e37.

Redacted: yes
Limitations: Проверка охватывает указанную операцию и окружение.
