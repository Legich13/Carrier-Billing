# EVID-GATE-RECHECK-DI-GREEN

Stage: 005
Task: none
Check: none
Command: make dev-test-filter app=service filter=CarrierConnectionTest
Gate: none
Verified manifest SHA-256: none
Exit code: 0
Observed at: 2026-11-30T21:58:51Z
Expected: воспроизвести замечание и проверить его устранение.
Observed: После изоляции начальных профиля, alias, URL и демонстрационных реквизитов команда прошла отдельно при operator и mock: 10 тестов/35 утверждений. Тот же потребитель послал именно GET /up, затем GET /v2/ping; через instance не послал запрос. При замене провайдера на always-assignment в изолированном контейнере тест упал на втором URL, exit 1.

Redacted: yes
Limitations: точечная проверка в рамках повторной приёмки.
