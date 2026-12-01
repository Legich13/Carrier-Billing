# Architecture / API / Ponytail

Snapshot SHA-256: 9bb4e89ff85711cc80b66351e4ebd0bc5f60c5d21d261a5f7c4f20d25b79e14d
Round: 1
Reviewer: standards_arch
Verdict: fix_required
B0: 0
B1: 2
B2: 0

Снимок проверен. B1: два положительных результата и общее число HTTP-запросов не обнаруживают повторный выбор assignment вместо второго адаптера. B1: специальное исключение для HealthController отключает все правила зависимостей и пропускает выборку из предметной таблицы. Сверены фактические /up, спецификации и planned F1–F5.
