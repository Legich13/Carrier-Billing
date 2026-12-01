# Architecture / API / Ponytail

Snapshot SHA-256: 7cfee73d48c9b926518fa32720ecdeb5913ddb98921d203b6124626f214681bf
Round: 1
Reviewer: review_architecture
Verdict: go
B0: 0
B1: 0
B2: 1

Сверены архитектурные границы и доказательства quality, pre-commit и холодного запуска. Проверены маршруты Nginx, PHP-FPM, связи Laravel, /up, OpenAPI/Scalar и ссылки Fumadocs. Оба навыка Ponytail применены. При изменённом SERVICE_PORT или MOCK_PORT инструмент Boost get-absolute-url продолжает использовать APP_URL со стандартным портом.

B2 rationale: Стандартный запуск, адреса входящих HTTP-запросов и маршрутизация внутри Compose корректны. Замечание касается ссылок из CLI при переопределении опубликованных портов.
B2 owner: Конфигурация Laravel и Compose
