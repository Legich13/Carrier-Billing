# EVID-GATE-PRECOMMIT-ATTEMPT-001

Stage: 005
Task: none
Check: none
Command: make pre-commit
Exit code: 0
Observed at: 2026-11-30T21:50:51Z
Gate: GATE-PRECOMMIT
Verified manifest SHA-256: 63974cde88ea2bf0453f4d1c7be287653f1ab404fe006431f3a43260b7fa7ef6

Expected: Контракт и хеши совпадают с текущим состоянием.

Observed: Независимый Compose-проект, новые базы и тома. Холодный запуск, изоляция, 37+27 тестов (114+82 assertions), оба набора линтеров, Scramble и 13 страниц документации прошли; временный проект удалён. Дополнительно все три варианта make dev-seed проверены (2+1+1 вызова сидеров).

Redacted: yes
Limitations: область текущего этапа.
