# Daily Pass

Daily Pass — тестовый проект ежедневной подписки с оплатой через мобильного оператора. Для локального запуска используются независимые Laravel-приложения подписки и имитации оператора, общий PostgreSQL и Redis, а также портал документации.

## Запуск

В корне репозитория выполните:

```sh
docker compose up
```

Первый запуск собирает образы, создаёт локальные ключи, применяет миграции и запускает независимые сидеры обоих приложений. Система готова, когда оба запроса готовности возвращают HTTP 200 и `status: ok`.

```sh
curl -fsS http://localhost:8080/up
curl -fsS http://localhost:8081/up
```

| Страница | Адрес |
| --- | --- |
| Документация проекта | [Fumadocs](http://localhost:8080/docs/) |
| API подписки | [Scalar](http://localhost:8080/scalar) · [OpenAPI](http://localhost:8080/api/docs/openapi.json) |
| API оператора | [Scalar](http://localhost:8081/scalar) · [OpenAPI](http://localhost:8081/api/docs/openapi.json) |

`docker compose down` останавливает стек с сохранением томов. Следующий `docker compose up` повторно использует данные и ключи. Для обоих портов есть переопределения `SERVICE_PORT` и `MOCK_PORT`.

## Демонстрация

В примерах используются синтетические адреса. Команды второго терминала рассчитаны на запущенный стек. Сервис подбирает работу каждые 10 секунд. Дата списания меняется в полночь UTC.

**Подключение и успешная оплата.** Отправьте запрос дважды. Сервис вернёт `ACTIVE`. Первое подключение создаёт одно приветствие. Дважды запустите подбор платежей и дождитесь SMS с операторским номером квитанции. Журнал mock покажет один успешный дебет за день.

```sh
post() { curl -fsS -H 'Content-Type: application/json' -H 'Accept: application/json' --data "$2" "http://localhost:8080$1"; }
mock() { docker compose exec -T --user www-data platform-mock php artisan "$@"; }
charge() { docker compose exec -T --user www-data service php artisan daily-pass:charge; }
sub=tel:71000000000001
payload=$(printf '{"msisdn":"%s"}' "$sub")
query=$(printf '{"subscriberId":"%s"}' "$sub")
mock mock:debit-code S1000
post /subscriptions/opt-in "$payload"
post /subscriptions/opt-in "$payload"
charge
charge
mock mock:journal "$sub"
post /subscriptions/status "$query"
```

**Сверка за день.** Команда принимает JSON на стандартном вводе. Поля ответа показывают результат, устойчивый ключ оплаты, ссылку оператора и отдельные попытки. В журнале mock можно сверить ту же ссылку. После ручного запуска очередь может ещё обрабатывать платежи.

```sh
printf '{"subscriberId":"%s","billingDay":"%s"}\n' "$sub" "$(date -u +%F)" |
  docker compose exec -T --user www-data service php artisan daily-pass:audit
```

**Повтор уведомления и отключение.** Сохраните время один раз и отправьте одно событие дважды. Сразу после запроса STOP сервис закрывает допуск к оплате. Пока оператор подтверждает отключение, статус показывает `STOP_PENDING`, затем `INACTIVE`. При повторном запуске задания число операций дебета для этого абонента сохраняется.

```sh
stamp=$(date -u '+%Y-%m-%dT%H:%M:%SZ')
mock mock:notify "$sub" REGISTERED "$stamp"
mock mock:notify "$sub" REGISTERED "$stamp"
mock mock:mo "$sub" STOP
charge
post /subscriptions/status "$query"
mock mock:journal "$sub"
```

**Недостаточный баланс и постоянная ошибка.** Код mock действует на все последующие дебеты. Выполните блок целиком со свежими синтетическими адресами. Перед сменой кода он дожидается `E1326` в финансовом аудите первого абонента, а перед возвратом к `S1000` — статуса `SUSPENDED` у второго. Если за минуту ожидаемый результат не появится, пример завершится с ошибкой и сохранит текущую настройку mock.

```sh
(
  set -e
  wait_for() {
    expected=$1
    shift
    deadline=$(( $(date +%s) + 60 ))
    while [ "$(date +%s)" -lt "$deadline" ]; do
      result=$("$@") || return 1
      case "$result" in *"$expected"*) printf '%s\n' "$result"; return 0 ;; esac
      sleep 1
    done
    printf 'Истекло время ожидания %s\n' "$expected" >&2
    return 1
  }
  audit() {
    printf '{"subscriberId":"%s","billingDay":"%s"}\n' "$1" "$2" |
      docker compose exec -T --user www-data service php artisan daily-pass:audit
  }

  day=$(date -u +%F)
  mock mock:debit-code E1326
  post /subscriptions/opt-in '{"msisdn":"tel:71000000000002"}'
  charge
  wait_for '"statusCode":"E1326"' audit tel:71000000000002 "$day"

  mock mock:debit-code E1308
  post /subscriptions/opt-in '{"msisdn":"tel:71000000000003"}'
  charge
  wait_for '"status":"SUSPENDED"' post /subscriptions/status '{"subscriberId":"tel:71000000000003"}'
  mock mock:debit-code S1000
)
```

При `E1326` разрешены ещё две попытки через 30 минут и 2 часа после предыдущей. После завершения примера оператор вернёт `S1000` при следующей разрешённой попытке. При `E1318` задержки составляют 1 и 5 минут. По окончании расчётного дня просроченная попытка истекает. Для повторной демонстрации на тех же томах возьмите свежие синтетические адреса. Тесты с управляемыми часами проверяют границы повторов без ожидания в реальном времени.

- [Архитектура и границы](ARCHITECTURE.md)
- [Команды разработки](docs/COMMANDS.md)
- [Решения по деньгам и SMS](DECISIONS.md)
- [Протокол plan_mode](plan/plan_mode.md)

## Команды разработчика для демонстрации

Из корня репозитория те же действия доступны через Make.

```sh
make dev-mock-debit-code mock_code=S1000
make dev-mock-notify mock_subscriber="$sub" mock_status=REGISTERED mock_timestamp="$stamp"
make dev-charge-daily
make dev-mock-journal mock_subscriber="$sub"
make dev-mock-mo mock_subscriber="$sub" mock_message=STOP
printf '{"subscriberId":"%s","billingDay":"%s"}\n' "$sub" "$(date -u +%F)" | make dev-billing-audit
```

## Работа с Laravel

Структура модулей `Subscriptions`, `Billing` и `Messaging` одинакова в обоих проектах. Проверяйте изменение по шагам из [руководства разработчика](docs/backend/README.md). Портал содержит [дерево приложения](http://localhost:8080/docs/architecture/layers/), [переключение оператора](http://localhost:8080/docs/architecture/carrier/) и [подготовку данных](http://localhost:8080/docs/development/seeding/).

```sh
make dev-test-filter app=service filter=CarrierConnectionTest
make dev-arch-check
make dev-seed
```

Для совместимого внешнего оператора меняется профиль подключения. Внешние реквизиты передаются только в `service`. Порядок применения окружения с сохранением томов описан в [руководстве по инфраструктуре](docs/INFRASTRUCTURE.md).
