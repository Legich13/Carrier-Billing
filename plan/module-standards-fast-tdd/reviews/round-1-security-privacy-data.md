# Security / Privacy / Data / PostgreSQL

Snapshot SHA-256: 9bb4e89ff85711cc80b66351e4ebd0bc5f60c5d21d261a5f7c4f20d25b79e14d
Round: 1
Reviewer: standards_security
Verdict: fix_required
B0: 0
B1: 1
B2: 1

Пересчитаны хеши. B1: make dev-seed создаёт CLI-контейнер и при вызове из новой оболочки может допустить demo на томах operator/production. B2: тест второго адаптера наследует адрес оператора из оболочки. Разделение ролей PostgreSQL и реквизитов, сохранность маркеров и planned F1–F5 подтверждены.

B2 rationale: Приоритет второго замечания ниже: тест предотвращает сетевой вызов и финальные проверки задают профиль mock. Исправить вместе с проверкой адресов.
B2 owner: Сопровождающий service
