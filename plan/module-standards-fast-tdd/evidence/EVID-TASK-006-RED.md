# EVID-TASK-006-RED

Stage: 002
Task: TASK-006
Check: CHECK-006
Command: docker compose run --build --rm --no-deps docs-check pnpm docs:check
Exit code: 1
Observed at: 2026-11-30T21:38:29Z
Gate: none
Verified manifest SHA-256: none

Expected: Инженерный маршрут, ссылки и действующие инструкции проверяются из контейнера документации.

Observed: Проверка инженерного маршрута упала с AssertionError: отсутствует architecture/index.mdx. Контракт проверяет семь страниц и канонические источники.

Redacted: yes
Limitations: область текущего этапа.
