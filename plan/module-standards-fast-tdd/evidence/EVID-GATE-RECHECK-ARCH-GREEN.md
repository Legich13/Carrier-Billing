# EVID-GATE-RECHECK-ARCH-GREEN

Stage: 005
Task: none
Check: none
Command: make dev-arch-check
Gate: none
Verified manifest SHA-256: none
Exit code: 0
Observed at: 2026-11-30T21:58:51Z
Expected: воспроизвести замечание и проверить его устранение.
Observed: По 21 тесту/47 утверждений на приложение. Разрешены только полные диагностические чтения migrations и Redis PING со статическими аргументами. Другие запросы, передача Builder, выбор профиля и обращения к прикладной инфраструктуре проверяются в HealthController.

Redacted: yes
Limitations: точечная проверка в рамках повторной приёмки.
