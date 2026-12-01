# EVID-CHECK-010-GREEN

Stage: 003
Task: TASK-006
Check: CHECK-010
Command: make dev-test-filter app=service filter=SubscriptionNotificationTest
Exit code: 0
Observed at: 2026-11-30T22:38:02Z
Gate: none
Verified manifest SHA-256: none

Expected: Повтор, устаревшее событие и непрозрачный alias не создают посторонней оплаты и не отменяют STOP.

Observed: Tests:    4 passed (39 assertions) Хеш локального обезличиваемого протокола команды: e95a8ed8f765b883cbde406cf3cef70c42240a841baaf557de6f7dd3e33e2c74.

Redacted: yes
Limitations: Проверка охватывает указанную операцию и окружение.
