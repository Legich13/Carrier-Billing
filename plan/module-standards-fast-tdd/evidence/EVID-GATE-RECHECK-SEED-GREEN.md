# EVID-GATE-RECHECK-SEED-GREEN

Stage: 005
Task: none
Check: none
Command: sh scripts/check-foundation
Gate: none
Verified manifest SHA-256: none
Exit code: 0
Observed at: 2026-11-30T22:00:28Z
Expected: воспроизвести замечание и проверить его устранение.
Observed: Та же чистая проверка успешна: из оболочки без профиля make dev-seed не запускает временный процесс для остановленного service. После старта сидирует действующее приложение с прежними operator/production и config:cache. Вернулись на mock, проверили данные, очереди и APP_KEY. Дополнительно на обновлённом обычном стенде прошли выбор обоих, service и platform-mock и HTTP на стандартных портах.

Redacted: yes
Limitations: точечная проверка в рамках повторной приёмки.
