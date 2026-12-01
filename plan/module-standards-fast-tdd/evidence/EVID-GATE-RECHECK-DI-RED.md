# EVID-GATE-RECHECK-DI-RED

Stage: 005
Task: none
Check: none
Command: make dev-test-filter app=service filter=CarrierConnectionTest
Gate: none
Verified manifest SHA-256: none
Exit code: 2
Observed at: 2026-11-30T21:57:58Z
Expected: воспроизвести замечание и проверить его устранение.
Observed: При исходном окружении operator тест второго адаптера выбрал адрес внешнего профиля и был остановлен Http::preventStrayRequests(). До усиления утверждений тест на изолированном мутанте, всегда использующем assignment, ошибочно прошёл.

Redacted: yes
Limitations: точечная проверка в рамках повторной приёмки.
