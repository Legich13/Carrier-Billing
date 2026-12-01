# EVID-TASK-007-QA

Stage: 004
Task: TASK-007
Check: CHECK-007
Command: php scripts/check-module-layout.php
Exit code: 0
Observed at: 2026-11-30T21:46:59Z
Gate: none
Verified manifest SHA-256: none

Expected: Оба дерева соответствуют шаблону и Make предоставляет текущую версию исходников для тестирования.

Observed: Из чистой копии на 8080/8081: docker compose up, оба /up, Scalar, OpenAPI и шесть страниц портала, вызов адаптера, смена профиля с config:cache, двойной seed, очереди и расшифровка данных после рестарта прошли. В другой чистой копии Make увидел новый файл с хоста: RED 1 failed, затем GREEN 1 passed. Кэш Pest теперь доступен www-data (исходный test -w exit 1, после изменения образа exit 0).

Redacted: yes
Limitations: область текущего этапа.
