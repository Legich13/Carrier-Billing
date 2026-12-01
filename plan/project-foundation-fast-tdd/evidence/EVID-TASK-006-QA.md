# EVID-TASK-006-QA

Stage: 004
Task: TASK-006
Check: CHECK-006
Command: make dev-foundation-check
Exit code: 0
Observed at: 2026-11-30T21:07:15Z
Gate: none
Verified manifest SHA-256: none

Expected: RED при отсутствии портала, GREEN и QA после HTTP-проверок документации.

Observed: Буквальный docker compose up на чистых томах. Оба /up, встречные HTTP-вызовы, изоляция PostgreSQL и Redis, вложенная страница и CSS Fumadocs, сохранность зашифрованного маркера при перезапуске.

Redacted: yes
Limitations: область текущего этапа.
