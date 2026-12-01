# EVID-TASK-005-QA

Stage: 004
Task: TASK-005
Check: CHECK-005
Command: make dev-arch-check
Exit code: 0
Observed at: 2026-11-30T21:47:07Z
Gate: none
Verified manifest SHA-256: none

Expected: Одинаковые нарушения обнаружены в любом приложении, допустимые границы приняты.

Observed: Повтор make dev-arch-check после рефакторинга: 15 passed и 41 assertions в service, столько же в platform-mock. Узкий допуск для своего конкретного репозитория в Service закреплён отдельным RED (1 failed) и GREEN. Тестируется реальная схема PostgreSQL.

Redacted: yes
Limitations: область текущего этапа.
