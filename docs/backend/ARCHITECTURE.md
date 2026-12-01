# Устройство Laravel-приложения

`service` владеет подпиской, решением списать суточную плату и сверкой попыток. `platform-mock` исполняет операцию на стороне оператора, выбирает настроенный код и хранит свой журнал. Обе стороны имеют свои пространства имён `App`, собственный `artisan` и базу PostgreSQL. Связь между приложениями проходит по HTTP через `gateway`.

## Куда положить файл

Подставьте `service` или `platform-mock` вместо `<app>` и `Subscriptions`, `Billing` или `Messaging` вместо `<Модуль>`. Дерево отражает физические каталоги приложения. Пустую ветку сохраняет `.gitkeep`.

```text
<app>/
  app/
    <Модуль>/
      Actions/                       один переход состояния и его транзакция
      Services/                      чтение и прикладные вычисления
      Contracts/                     интерфейсы, нужные этому модулю
      DTO/                           типизированные неизменяемые входы и результаты
      Infrastructure/Persistence/    SQL, блокировки, Eloquent → DTO
      Infrastructure/Http/           внешний протокол и преобразование ответа
    Http/Controllers/Api/<Модуль>/   вход в use case
    Http/Requests/Api/<Модуль>/      нормализация и проверка пользовательского ввода
    Http/Resources/<Модуль>/         явный перечень полей ответа
    Jobs/<Модуль>/                   повторяемая работа по устойчивому ID
    Models/                          таблица, связи, casts
    Providers/                       регистрация реализации контракта
  bootstrap/providers.php            подключение провайдера
  config/                            параметры окружения Laravel
  database/{migrations,factories,seeders}/
  routes/api.php
  tests/{Architecture,Feature,Unit}/
```

Route связывает путь с контроллером. Laravel выполняет валидацию FormRequest до вызова `__invoke`. Контроллер передаёт типизированный вход в Action для записи или Service для чтения. Repository получает модель, пока соединение и транзакция находятся под его контролем. Resource сериализует готовые значения. Миграции, фабрики и диагностический `HealthController` обращаются к хранилищам напрямую в своей узкой роли.

## F3. Один суточный дебет в двух приложениях

Команда `daily-pass:charge` и планировщик передают обработку подписчиков в очередь. Рабочий адаптер проверки связи и его тест описаны в [контракте интеграции](API_CONTRACT.md).

| Шаг | Файл относительно корня репозитория | Ответственность |
| --- | --- | --- |
| Запуск | `service/app/Jobs/Billing/ChargeSubscriberForDay.php` | Получить ID подписчика и расчётный день, вызвать Action. Повтор Job сохраняет логический ключ. |
| Допуск к списанию | `service/app/Billing/Actions/ChargeSubscriberForDayAction.php` | Под общей для абонента блокировкой проверить допуск и зафиксировать попытку до отправки. После ответа сохранить исход отдельной транзакцией. |
| Блокировка | `service/app/Billing/Infrastructure/Persistence/EloquentDailyDebitRepository.php` | Получить нужную строку под блокировкой, записать намерение и попытку, применить уникальное ограничение БД. |
| Выход к оператору | `service/app/Billing/Contracts/CarrierDebitGateway.php`, `service/app/Billing/DTO/DebitRequestDTO.php`, `service/app/Billing/Infrastructure/Http/Assignment/HttpCarrierDebitGateway.php` | Получить через DI адаптер. Передать прежний `externalTrxId`, сумму с двумя знаками и идентификатор абонента. |
| Вход в mock | `platform-mock/routes/api.php`, `platform-mock/app/Http/Requests/Api/Billing/DirectDebitRequest.php`, `platform-mock/app/Http/Controllers/Api/Billing/DirectDebitController.php` | Принять `POST /caas/direct/debit`, проверить контракт, преобразовать вход в `platform-mock/app/Billing/DTO/DirectDebitDTO.php`. |
| Исполнение | `platform-mock/app/Billing/Actions/RecordDebitAction.php`, `platform-mock/app/Billing/Infrastructure/Persistence/EloquentDebitRepository.php` | В собственной транзакции защитить дебет от повторной доставки по ключу. Сохранить результат в журнале оператора. |
| Возврат | `platform-mock/app/Http/Resources/Billing/DirectDebitResource.php`, `service/app/Billing/DTO/DebitResultDTO.php` | Mock отдаёт поля оператора. Адаптер сервиса переводит ответ в типизированный результат. Для квитанции нужны подтверждённый успех и `referenceId`. |
| Тесты | `platform-mock/tests/Feature/Billing/DirectDebitTest.php`, `service/tests/Feature/Billing/DailyChargeTest.php` | Проверить реальный дебет и историю сервиса независимо. Потерять ответ после записи в mock, перезапустить отправителя и повторить с тем же ключом. |

HTTP-вызов оставляет два независимых результата в двух БД. Если ответ потерялся, локальный откат сервиса не отменяет списание у оператора. `E1337` подтверждает повтор запроса. Для квитанции по-прежнему требуется подтверждение результата и ссылки оператора. См. [правила данных и блокировок](repositories.md).

## F5. Чтение состояния подписки

Запрос `POST /subscriptions/status` проверяет HTTP-тест `service/tests/Feature/Subscriptions/ShowSubscriberStatusTest.php`. Проверяются известный абонент, отсутствие записи, отказ валидации и состав ответа.

1. `service/routes/api.php` связывает маршрут с `service/app/Http/Controllers/Api/Subscriptions/ShowSubscriberStatusController.php`. `service/app/Http/Requests/Api/Subscriptions/ShowSubscriberStatusRequest.php` проверяет строку `subscriberId`, сохраняя непрозрачный адрес оператора.
2. `service/app/Subscriptions/Services/SubscriberStatusService.php` запрашивает состояние через `service/app/Subscriptions/Infrastructure/Persistence/SubscriberStatusReadRepository.php`. Для локального чтения достаточно конкретного репозитория. Он выполняет запрос и выдаёт `service/app/Subscriptions/DTO/SubscriberStatusDTO.php` либо явный результат отсутствия записи.
3. `service/app/Http/Resources/Subscriptions/SubscriberStatusResource.php` перечисляет публичные поля. Сервис читает собственное подтверждённое состояние. Для этой операции не нужны блокировка записи, HTTP-запрос в mock или постановка Job.
4. Страница F5 связывает `service.subscriberStatus` с опубликованной схемой Scramble.
