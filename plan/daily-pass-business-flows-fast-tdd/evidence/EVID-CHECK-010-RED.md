# EVID-CHECK-010-RED

Stage: 002
Task: TASK-006
Check: CHECK-010
Command: make dev-test-filter app=service filter=SubscriptionNotificationTest
Exit code: 2
Observed at: 2026-11-30T22:22:12Z
Gate: none
Verified manifest SHA-256: none

Expected: Повтор, устаревшее событие и непрозрачный alias не создают посторонней оплаты и не отменяют STOP.

Observed: Публичная операция из сценария ещё отсутствует. Expected response status code [200] but received 404. Хеш локального обезличиваемого протокола команды: 69068f5030b330b773cba50b0cb7d7a072698f4f2f22f923f32328886eacb171.

Redacted: yes
Limitations: Проверка охватывает указанную операцию и окружение.
