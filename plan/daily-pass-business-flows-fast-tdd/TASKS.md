# Tasks

## TASK-001 · Контракт оператора и подписки

```json
{
  "id": "TASK-001",
  "stage": "000",
  "title": "Контракт оператора и подписки",
  "objective": "Каркас содержит только диагностику. Входные уведомления не содержат eventId, MO не содержит времени, у MT отсутствует ключ повторной доставки. Для квитанции требуется подтверждённый S1000 и ссылка оператора.",
  "agentRole": "business_system",
  "executionMode": "read_only_subagent",
  "dependsOn": [],
  "ownedPaths": [],
  "createPaths": [],
  "deletePaths": [],
  "verificationMode": "inspection",
  "checks": [
    {
      "id": "CHECK-001",
      "kind": "inspection",
      "command": "Сопоставить F1–F5, приложение к заданию и действующие маршруты.",
      "expected": "Каркас содержит только диагностику. Входные уведомления не содержат eventId, MO не содержит времени, у MT отсутствует ключ повторной доставки. Для квитанции требуется подтверждённый S1000 и ссылка оператора."
    }
  ],
  "skills": [
    {
      "id": "ponytail:ponytail",
      "applyAt": [
        "analysis"
      ],
      "purpose": "Ограничить изменение проверяемыми сценариями подписки, оплаты и документации.",
      "expectedOutcome": "В реализации используются существующие модули, штатные зависимости и нужные для требования проверки."
    }
  ],
  "requirementIds": [
    "REQ-001",
    "REQ-002",
    "REQ-003",
    "REQ-004",
    "REQ-005",
    "REQ-006"
  ],
  "acceptanceIds": [
    "AC-001",
    "AC-002",
    "AC-003",
    "AC-004",
    "AC-005",
    "AC-006"
  ]
}
```

## TASK-002 · Границы приложений и данных

```json
{
  "id": "TASK-002",
  "stage": "000",
  "title": "Границы приложений и данных",
  "objective": "Локальные БД и роли изолированы. В Compose отсутствуют worker и scheduler. Сериализация допуска и STOP должна переживать отдельные коммиты аудита до HTTP. Идентичный ключ дебета хранится в PostgreSQL.",
  "agentRole": "architecture_codebase",
  "executionMode": "read_only_subagent",
  "dependsOn": [],
  "ownedPaths": [],
  "createPaths": [],
  "deletePaths": [],
  "verificationMode": "inspection",
  "checks": [
    {
      "id": "CHECK-002",
      "kind": "inspection",
      "command": "Проверить владельцев хранилищ, профили Laravel и процессы Compose.",
      "expected": "Локальные БД и роли изолированы. В Compose отсутствуют worker и scheduler. Сериализация допуска и STOP должна переживать отдельные коммиты аудита до HTTP. Идентичный ключ дебета хранится в PostgreSQL."
    }
  ],
  "skills": [
    {
      "id": "ponytail:ponytail",
      "applyAt": [
        "analysis"
      ],
      "purpose": "Ограничить изменение проверяемыми сценариями подписки, оплаты и документации.",
      "expectedOutcome": "В реализации используются существующие модули, штатные зависимости и нужные для требования проверки."
    }
  ],
  "requirementIds": [
    "REQ-003",
    "REQ-004",
    "REQ-006",
    "REQ-008",
    "REQ-009",
    "REQ-010"
  ],
  "acceptanceIds": [
    "AC-003",
    "AC-004",
    "AC-006",
    "AC-008",
    "AC-009",
    "AC-010"
  ]
}
```

## TASK-003 · Конкуренция и критерии проверки

```json
{
  "id": "TASK-003",
  "stage": "000",
  "title": "Конкуренция и критерии проверки",
  "objective": "Финансовая проверка сравнивает обе стороны HTTP. Нужны две очередности STOP, сбой после фиксации оператором и сохранение состояния на прежних томах при смене профиля. Восстановление очереди подбирает работу каждые 10 секунд.",
  "agentRole": "qa_risk",
  "executionMode": "read_only_subagent",
  "dependsOn": [],
  "ownedPaths": [],
  "createPaths": [],
  "deletePaths": [],
  "verificationMode": "inspection",
  "checks": [
    {
      "id": "CHECK-003",
      "kind": "inspection",
      "command": "Сопоставить оба порядка STOP и восстановление после потери ответа с тестами, протоколом и smoke.",
      "expected": "Финансовая проверка сравнивает обе стороны HTTP. Нужны две очередности STOP, сбой после фиксации оператором и сохранение состояния на прежних томах при смене профиля. Восстановление очереди подбирает работу каждые 10 секунд."
    }
  ],
  "skills": [
    {
      "id": "ponytail:ponytail",
      "applyAt": [
        "analysis"
      ],
      "purpose": "Ограничить изменение проверяемыми сценариями подписки, оплаты и документации.",
      "expectedOutcome": "В реализации используются существующие модули, штатные зависимости и нужные для требования проверки."
    }
  ],
  "requirementIds": [
    "REQ-003",
    "REQ-004",
    "REQ-007",
    "REQ-008",
    "REQ-009",
    "REQ-010"
  ],
  "acceptanceIds": [
    "AC-003",
    "AC-004",
    "AC-007",
    "AC-008",
    "AC-009",
    "AC-010"
  ]
}
```

## TASK-004 · Точная исходная поверхность

```json
{
  "id": "TASK-004",
  "stage": "001",
  "title": "Точная исходная поверхность",
  "objective": "Все единицы записи отнесены к одному владельцу, существующие файлы хешированы, для отсутствующих зафиксирован MISSING.",
  "agentRole": "orchestrator",
  "executionMode": "orchestrator",
  "dependsOn": [
    "TASK-001",
    "TASK-002",
    "TASK-003"
  ],
  "ownedPaths": [],
  "createPaths": [],
  "deletePaths": [],
  "verificationMode": "inspection",
  "checks": [
    {
      "id": "CHECK-004",
      "kind": "inspection",
      "command": "Проверить навыки, доступность Docker, неизменность архитектуры и зафиксировать SHA-256 исходного состояния каждого точного пути.",
      "expected": "Все единицы записи отнесены к одному владельцу, существующие файлы хешированы, для отсутствующих зафиксирован MISSING."
    }
  ],
  "skills": [
    {
      "id": "ponytail:ponytail",
      "applyAt": [
        "verification"
      ],
      "purpose": "Ограничить изменение проверяемыми сценариями подписки, оплаты и документации.",
      "expectedOutcome": "В реализации используются существующие модули, штатные зависимости и нужные для требования проверки."
    }
  ],
  "requirementIds": [
    "REQ-010"
  ],
  "acceptanceIds": [
    "AC-010"
  ]
}
```

## TASK-005 · Оператор и журнал mock

```json
{
  "id": "TASK-005",
  "stage": "002",
  "title": "Оператор и журнал mock",
  "objective": "Коды §E проверены; конкурирующие запросы и повтор после E1326 дают максимум один фактический дебет, некорректная сумма и реквизиты отклонены. В журнале MT видны принятые сообщения, MO достигает callback сервиса с полями §C. Обе операции подписки и callback §B используют wire-контракт, включая непрозрачного абонента. Инициализация mock сохраняет выбранный код ответа и журналы при повторном запуске.",
  "agentRole": "operator_writer",
  "executionMode": "writer",
  "dependsOn": [
    "TASK-004"
  ],
  "ownedPaths": [
    "platform-mock/app/Billing/Actions/RecordDebitAction.php",
    "platform-mock/app/Billing/DTO/DirectDebitDTO.php",
    "platform-mock/app/Billing/DTO/DirectDebitResultDTO.php",
    "platform-mock/app/Billing/Infrastructure/Persistence/EloquentDebitRepository.php",
    "platform-mock/app/Console/Commands/ConfigureDebitCommand.php",
    "platform-mock/app/Console/Commands/PushMoCommand.php",
    "platform-mock/app/Console/Commands/PushNotificationCommand.php",
    "platform-mock/app/Console/Commands/ReadJournalCommand.php",
    "platform-mock/app/Http/Controllers/Api/Billing/DirectDebitController.php",
    "platform-mock/app/Http/Controllers/Api/Messaging/SendSmsController.php",
    "platform-mock/app/Http/Controllers/Api/Subscriptions/SubscriptionSendController.php",
    "platform-mock/app/Http/Requests/Api/Billing/DirectDebitRequest.php",
    "platform-mock/app/Http/Requests/Api/CarrierRequest.php",
    "platform-mock/app/Http/Requests/Api/Messaging/SendSmsRequest.php",
    "platform-mock/app/Http/Requests/Api/Subscriptions/SubscriptionSendRequest.php",
    "platform-mock/app/Http/Resources/Billing/DirectDebitResource.php",
    "platform-mock/app/Http/Resources/Messaging/SendSmsResource.php",
    "platform-mock/app/Http/Resources/Subscriptions/SubscriptionSendResource.php",
    "platform-mock/app/Messaging/Actions/RecordSmsAction.php",
    "platform-mock/app/Messaging/DTO/SendSmsDTO.php",
    "platform-mock/app/Messaging/Infrastructure/Persistence/EloquentSmsRepository.php",
    "platform-mock/app/Models/MockDebit.php",
    "platform-mock/app/Models/MockDebitSetting.php",
    "platform-mock/app/Models/MockSms.php",
    "platform-mock/app/Models/MockSubscription.php",
    "platform-mock/app/Providers/AppServiceProvider.php",
    "platform-mock/app/Subscriptions/Actions/RecordSubscriptionAction.php",
    "platform-mock/app/Subscriptions/Contracts/ServiceCallbackGateway.php",
    "platform-mock/app/Subscriptions/DTO/SubscriptionResultDTO.php",
    "platform-mock/app/Subscriptions/DTO/SubscriptionSendDTO.php",
    "platform-mock/app/Subscriptions/Infrastructure/Http/Assignment/HttpServiceCallbackGateway.php",
    "platform-mock/app/Subscriptions/Infrastructure/Persistence/EloquentSubscriptionRepository.php",
    "platform-mock/config/seeding.php",
    "platform-mock/database/factories/MockDebitFactory.php",
    "platform-mock/database/factories/MockDebitSettingFactory.php",
    "platform-mock/database/factories/MockSmsFactory.php",
    "platform-mock/database/factories/MockSubscriptionFactory.php",
    "platform-mock/database/migrations/2026_12_01_010000_create_mock_operator_tables.php",
    "platform-mock/database/seeders/MockDebitSettingSeeder.php",
    "platform-mock/routes/api.php",
    "platform-mock/tests/Feature/Billing/DirectDebitTest.php",
    "platform-mock/tests/Feature/DatabaseSeederTest.php",
    "platform-mock/tests/Feature/Messaging/CarrierMessagingTest.php",
    "platform-mock/tests/Feature/Subscriptions/CarrierSubscriptionTest.php"
  ],
  "createPaths": [
    "platform-mock/app/Billing/Actions/RecordDebitAction.php",
    "platform-mock/app/Billing/DTO/DirectDebitDTO.php",
    "platform-mock/app/Billing/DTO/DirectDebitResultDTO.php",
    "platform-mock/app/Billing/Infrastructure/Persistence/EloquentDebitRepository.php",
    "platform-mock/app/Console/Commands/ConfigureDebitCommand.php",
    "platform-mock/app/Console/Commands/PushMoCommand.php",
    "platform-mock/app/Console/Commands/PushNotificationCommand.php",
    "platform-mock/app/Console/Commands/ReadJournalCommand.php",
    "platform-mock/app/Http/Controllers/Api/Billing/DirectDebitController.php",
    "platform-mock/app/Http/Controllers/Api/Messaging/SendSmsController.php",
    "platform-mock/app/Http/Controllers/Api/Subscriptions/SubscriptionSendController.php",
    "platform-mock/app/Http/Requests/Api/Billing/DirectDebitRequest.php",
    "platform-mock/app/Http/Requests/Api/CarrierRequest.php",
    "platform-mock/app/Http/Requests/Api/Messaging/SendSmsRequest.php",
    "platform-mock/app/Http/Requests/Api/Subscriptions/SubscriptionSendRequest.php",
    "platform-mock/app/Http/Resources/Billing/DirectDebitResource.php",
    "platform-mock/app/Http/Resources/Messaging/SendSmsResource.php",
    "platform-mock/app/Http/Resources/Subscriptions/SubscriptionSendResource.php",
    "platform-mock/app/Messaging/Actions/RecordSmsAction.php",
    "platform-mock/app/Messaging/DTO/SendSmsDTO.php",
    "platform-mock/app/Messaging/Infrastructure/Persistence/EloquentSmsRepository.php",
    "platform-mock/app/Models/MockDebit.php",
    "platform-mock/app/Models/MockDebitSetting.php",
    "platform-mock/app/Models/MockSms.php",
    "platform-mock/app/Models/MockSubscription.php",
    "platform-mock/app/Subscriptions/Actions/RecordSubscriptionAction.php",
    "platform-mock/app/Subscriptions/Contracts/ServiceCallbackGateway.php",
    "platform-mock/app/Subscriptions/DTO/SubscriptionResultDTO.php",
    "platform-mock/app/Subscriptions/DTO/SubscriptionSendDTO.php",
    "platform-mock/app/Subscriptions/Infrastructure/Http/Assignment/HttpServiceCallbackGateway.php",
    "platform-mock/app/Subscriptions/Infrastructure/Persistence/EloquentSubscriptionRepository.php",
    "platform-mock/database/factories/MockDebitFactory.php",
    "platform-mock/database/factories/MockDebitSettingFactory.php",
    "platform-mock/database/factories/MockSmsFactory.php",
    "platform-mock/database/factories/MockSubscriptionFactory.php",
    "platform-mock/database/migrations/2026_12_01_010000_create_mock_operator_tables.php",
    "platform-mock/database/seeders/MockDebitSettingSeeder.php",
    "platform-mock/tests/Feature/Billing/DirectDebitTest.php",
    "platform-mock/tests/Feature/Messaging/CarrierMessagingTest.php",
    "platform-mock/tests/Feature/Subscriptions/CarrierSubscriptionTest.php"
  ],
  "deletePaths": [],
  "verificationMode": "tdd",
  "checks": [
    {
      "id": "CHECK-005",
      "kind": "tdd",
      "command": "make dev-test-filter app=platform-mock filter=DirectDebitTest",
      "expected": "Коды §E проверены; конкурирующие запросы и повтор после E1326 дают максимум один фактический дебет, некорректная сумма и реквизиты отклонены."
    },
    {
      "id": "CHECK-006",
      "kind": "tdd",
      "command": "make dev-test-filter app=platform-mock filter=CarrierMessagingTest",
      "expected": "В журнале MT видны принятые сообщения, MO достигает callback сервиса с полями §C."
    },
    {
      "id": "CHECK-007",
      "kind": "tdd",
      "command": "make dev-test-filter app=platform-mock filter=CarrierSubscriptionTest",
      "expected": "Обе операции подписки и callback §B используют wire-контракт, включая непрозрачного абонента."
    },
    {
      "id": "CHECK-008",
      "kind": "tdd",
      "command": "make dev-test-filter app=platform-mock filter=DatabaseSeederTest",
      "expected": "Инициализация mock сохраняет выбранный код ответа и журналы при повторном запуске."
    }
  ],
  "skills": [
    {
      "id": "ponytail:ponytail",
      "applyAt": [
        "design",
        "refactor",
        "verification"
      ],
      "purpose": "Ограничить изменение проверяемыми сценариями подписки, оплаты и документации.",
      "expectedOutcome": "В реализации используются существующие модули, штатные зависимости и нужные для требования проверки."
    },
    {
      "id": "tdd",
      "applyAt": [
        "red",
        "green",
        "refactor",
        "verification"
      ],
      "purpose": "Зафиксировать наблюдение по публичной границе до реализации.",
      "expectedOutcome": "Один CHECK связывает ожидаемый RED, исправленный GREEN и повтор после рефакторинга."
    }
  ],
  "requirementIds": [
    "REQ-003",
    "REQ-006",
    "REQ-007",
    "REQ-008",
    "REQ-010"
  ],
  "acceptanceIds": [
    "AC-003",
    "AC-006",
    "AC-007",
    "AC-008",
    "AC-010"
  ]
}
```

## TASK-006 · Сервис подписки, расчёты и доставка

```json
{
  "id": "TASK-006",
  "stage": "002",
  "title": "Сервис подписки, расчёты и доставка",
  "objective": "Параллельные запросы создают одну регистрацию и одно уведомление, ошибки и MSISDN проверены. Повтор, устаревшее событие и непрозрачный alias не создают посторонней оплаты и не отменяют STOP. Отдельные процессы, повтор одного дня, граница UTC и разные абоненты дают максимум одну оплату на абонента и день с прежним ключом. Все пять кодов и неопределённый ответ имеют ограниченную политику и проверенный аудит; отсутствие подтверждения исключает квитанцию. Детерминированы два порядка STOP и оплаты, после подтверждения отключения не начинается ни одной новой отправки. Известный, неизвестный и неверный идентификаторы дают 200, 404 и 422; чтение не меняет состояние. Аудит по абоненту и дню объясняет исход, историю попыток и ссылки. Приветствие, прощание и квитанция имеют один intent на событие; при неоднозначности MT повтор исключён. Повторный seed сохраняет финансовый исход и отключение. Смена профиля и повтор старой demo Job исключают исходящий HTTP.",
  "agentRole": "service_writer",
  "executionMode": "writer",
  "dependsOn": [
    "TASK-004"
  ],
  "ownedPaths": [
    "service/app/Billing/Actions/ChargeSubscriberForDayAction.php",
    "service/app/Billing/Actions/DispatchDailyChargesAction.php",
    "service/app/Billing/Contracts/CarrierDebitGateway.php",
    "service/app/Billing/DTO/BillingAuditDTO.php",
    "service/app/Billing/DTO/DebitAttemptDTO.php",
    "service/app/Billing/DTO/DebitRequestDTO.php",
    "service/app/Billing/DTO/DebitResultDTO.php",
    "service/app/Billing/Infrastructure/Http/Assignment/CarrierHttpClient.php",
    "service/app/Billing/Infrastructure/Http/Assignment/HttpCarrierDebitGateway.php",
    "service/app/Billing/Infrastructure/Persistence/EloquentDailyDebitRepository.php",
    "service/app/Billing/Services/BillingAuditService.php",
    "service/app/Console/Commands/AuditDailyPassCommand.php",
    "service/app/Console/Commands/ChargeDailyPassCommand.php",
    "service/app/Http/Controllers/Api/Messaging/ReceiveSmsController.php",
    "service/app/Http/Controllers/Api/Subscriptions/OptInController.php",
    "service/app/Http/Controllers/Api/Subscriptions/ShowSubscriberStatusController.php",
    "service/app/Http/Controllers/Api/Subscriptions/SubscriptionNotificationController.php",
    "service/app/Http/Requests/Api/Messaging/ReceiveSmsRequest.php",
    "service/app/Http/Requests/Api/Subscriptions/OptInRequest.php",
    "service/app/Http/Requests/Api/Subscriptions/ShowSubscriberStatusRequest.php",
    "service/app/Http/Requests/Api/Subscriptions/SubscriptionNotificationRequest.php",
    "service/app/Http/Resources/Subscriptions/CallbackAckResource.php",
    "service/app/Http/Resources/Subscriptions/SubscriberStatusResource.php",
    "service/app/Jobs/Billing/ChargeSubscriberForDay.php",
    "service/app/Jobs/Messaging/SendPendingSms.php",
    "service/app/Messaging/Actions/DeliverSmsAction.php",
    "service/app/Messaging/Contracts/CarrierSmsGateway.php",
    "service/app/Messaging/Contracts/SmsOutbox.php",
    "service/app/Messaging/DTO/SmsMessageDTO.php",
    "service/app/Messaging/Infrastructure/Http/Assignment/HttpCarrierSmsGateway.php",
    "service/app/Messaging/Infrastructure/Persistence/SmsIntentRepository.php",
    "service/app/Models/DailyDebit.php",
    "service/app/Models/DebitAttempt.php",
    "service/app/Models/SmsIntent.php",
    "service/app/Models/Subscriber.php",
    "service/app/Models/SubscriptionNotification.php",
    "service/app/Providers/CarrierServiceProvider.php",
    "service/app/Subscriptions/Actions/ApplyNotificationAction.php",
    "service/app/Subscriptions/Actions/OptInAction.php",
    "service/app/Subscriptions/Actions/StopSubscriptionAction.php",
    "service/app/Subscriptions/Contracts/CarrierSubscriptionGateway.php",
    "service/app/Subscriptions/Contracts/SubscriberGuard.php",
    "service/app/Subscriptions/DTO/SubscriberStatusDTO.php",
    "service/app/Subscriptions/DTO/SubscriptionNotificationDTO.php",
    "service/app/Subscriptions/DTO/SubscriptionResultDTO.php",
    "service/app/Subscriptions/Infrastructure/Http/Assignment/HttpCarrierSubscriptionGateway.php",
    "service/app/Subscriptions/Infrastructure/Persistence/PostgresSubscriberGuard.php",
    "service/app/Subscriptions/Infrastructure/Persistence/SubscriberRepository.php",
    "service/app/Subscriptions/Infrastructure/Persistence/SubscriberStatusReadRepository.php",
    "service/app/Subscriptions/Services/SubscriberStatusService.php",
    "service/bootstrap/app.php",
    "service/config/carrier.php",
    "service/config/seeding.php",
    "service/database/factories/DailyDebitFactory.php",
    "service/database/factories/DebitAttemptFactory.php",
    "service/database/factories/SmsIntentFactory.php",
    "service/database/factories/SubscriberFactory.php",
    "service/database/factories/SubscriptionNotificationFactory.php",
    "service/database/migrations/2026_12_01_010000_create_daily_pass_tables.php",
    "service/database/seeders/DemoSubscriberSeeder.php",
    "service/routes/api.php",
    "service/routes/console.php",
    "service/tests/Feature/Billing/BillingAuditTest.php",
    "service/tests/Feature/Billing/ChargeRetryTest.php",
    "service/tests/Feature/Billing/DailyChargeTest.php",
    "service/tests/Feature/Billing/StopChargeRaceTest.php",
    "service/tests/Feature/CarrierConnectionTest.php",
    "service/tests/Feature/DatabaseSeederTest.php",
    "service/tests/Feature/Messaging/SmsDeliveryTest.php",
    "service/tests/Feature/Subscriptions/OptInTest.php",
    "service/tests/Feature/Subscriptions/ShowSubscriberStatusTest.php",
    "service/tests/Feature/Subscriptions/SubscriptionNotificationTest.php",
    "service/tests/Support/DailyPassCase.php"
  ],
  "createPaths": [
    "service/app/Billing/Actions/ChargeSubscriberForDayAction.php",
    "service/app/Billing/Actions/DispatchDailyChargesAction.php",
    "service/app/Billing/Contracts/CarrierDebitGateway.php",
    "service/app/Billing/DTO/BillingAuditDTO.php",
    "service/app/Billing/DTO/DebitAttemptDTO.php",
    "service/app/Billing/DTO/DebitRequestDTO.php",
    "service/app/Billing/DTO/DebitResultDTO.php",
    "service/app/Billing/Infrastructure/Http/Assignment/CarrierHttpClient.php",
    "service/app/Billing/Infrastructure/Http/Assignment/HttpCarrierDebitGateway.php",
    "service/app/Billing/Infrastructure/Persistence/EloquentDailyDebitRepository.php",
    "service/app/Billing/Services/BillingAuditService.php",
    "service/app/Console/Commands/AuditDailyPassCommand.php",
    "service/app/Console/Commands/ChargeDailyPassCommand.php",
    "service/app/Http/Controllers/Api/Messaging/ReceiveSmsController.php",
    "service/app/Http/Controllers/Api/Subscriptions/OptInController.php",
    "service/app/Http/Controllers/Api/Subscriptions/ShowSubscriberStatusController.php",
    "service/app/Http/Controllers/Api/Subscriptions/SubscriptionNotificationController.php",
    "service/app/Http/Requests/Api/Messaging/ReceiveSmsRequest.php",
    "service/app/Http/Requests/Api/Subscriptions/OptInRequest.php",
    "service/app/Http/Requests/Api/Subscriptions/ShowSubscriberStatusRequest.php",
    "service/app/Http/Requests/Api/Subscriptions/SubscriptionNotificationRequest.php",
    "service/app/Http/Resources/Subscriptions/CallbackAckResource.php",
    "service/app/Http/Resources/Subscriptions/SubscriberStatusResource.php",
    "service/app/Jobs/Billing/ChargeSubscriberForDay.php",
    "service/app/Jobs/Messaging/SendPendingSms.php",
    "service/app/Messaging/Actions/DeliverSmsAction.php",
    "service/app/Messaging/Contracts/CarrierSmsGateway.php",
    "service/app/Messaging/Contracts/SmsOutbox.php",
    "service/app/Messaging/DTO/SmsMessageDTO.php",
    "service/app/Messaging/Infrastructure/Http/Assignment/HttpCarrierSmsGateway.php",
    "service/app/Messaging/Infrastructure/Persistence/SmsIntentRepository.php",
    "service/app/Models/DailyDebit.php",
    "service/app/Models/DebitAttempt.php",
    "service/app/Models/SmsIntent.php",
    "service/app/Models/Subscriber.php",
    "service/app/Models/SubscriptionNotification.php",
    "service/app/Subscriptions/Actions/ApplyNotificationAction.php",
    "service/app/Subscriptions/Actions/OptInAction.php",
    "service/app/Subscriptions/Actions/StopSubscriptionAction.php",
    "service/app/Subscriptions/Contracts/CarrierSubscriptionGateway.php",
    "service/app/Subscriptions/Contracts/SubscriberGuard.php",
    "service/app/Subscriptions/DTO/SubscriberStatusDTO.php",
    "service/app/Subscriptions/DTO/SubscriptionNotificationDTO.php",
    "service/app/Subscriptions/DTO/SubscriptionResultDTO.php",
    "service/app/Subscriptions/Infrastructure/Http/Assignment/HttpCarrierSubscriptionGateway.php",
    "service/app/Subscriptions/Infrastructure/Persistence/PostgresSubscriberGuard.php",
    "service/app/Subscriptions/Infrastructure/Persistence/SubscriberRepository.php",
    "service/app/Subscriptions/Infrastructure/Persistence/SubscriberStatusReadRepository.php",
    "service/app/Subscriptions/Services/SubscriberStatusService.php",
    "service/database/factories/DailyDebitFactory.php",
    "service/database/factories/DebitAttemptFactory.php",
    "service/database/factories/SmsIntentFactory.php",
    "service/database/factories/SubscriberFactory.php",
    "service/database/factories/SubscriptionNotificationFactory.php",
    "service/database/migrations/2026_12_01_010000_create_daily_pass_tables.php",
    "service/database/seeders/DemoSubscriberSeeder.php",
    "service/routes/console.php",
    "service/tests/Feature/Billing/BillingAuditTest.php",
    "service/tests/Feature/Billing/ChargeRetryTest.php",
    "service/tests/Feature/Billing/DailyChargeTest.php",
    "service/tests/Feature/Billing/StopChargeRaceTest.php",
    "service/tests/Feature/Messaging/SmsDeliveryTest.php",
    "service/tests/Feature/Subscriptions/OptInTest.php",
    "service/tests/Feature/Subscriptions/ShowSubscriberStatusTest.php",
    "service/tests/Feature/Subscriptions/SubscriptionNotificationTest.php",
    "service/tests/Support/DailyPassCase.php"
  ],
  "deletePaths": [],
  "verificationMode": "tdd",
  "checks": [
    {
      "id": "CHECK-009",
      "kind": "tdd",
      "command": "make dev-test-filter app=service filter=OptInTest",
      "expected": "Параллельные запросы создают одну регистрацию и одно уведомление, ошибки и MSISDN проверены."
    },
    {
      "id": "CHECK-010",
      "kind": "tdd",
      "command": "make dev-test-filter app=service filter=SubscriptionNotificationTest",
      "expected": "Повтор, устаревшее событие и непрозрачный alias не создают посторонней оплаты и не отменяют STOP."
    },
    {
      "id": "CHECK-011",
      "kind": "tdd",
      "command": "make dev-test-filter app=service filter=DailyChargeTest",
      "expected": "Отдельные процессы, повтор одного дня, граница UTC и разные абоненты дают максимум одну оплату на абонента и день с прежним ключом."
    },
    {
      "id": "CHECK-012",
      "kind": "tdd",
      "command": "make dev-test-filter app=service filter=ChargeRetryTest",
      "expected": "Все пять кодов и неопределённый ответ имеют ограниченную политику и проверенный аудит; отсутствие подтверждения исключает квитанцию."
    },
    {
      "id": "CHECK-013",
      "kind": "tdd",
      "command": "make dev-test-filter app=service filter=StopChargeRaceTest",
      "expected": "Детерминированы два порядка STOP и оплаты, после подтверждения отключения не начинается ни одной новой отправки."
    },
    {
      "id": "CHECK-014",
      "kind": "tdd",
      "command": "make dev-test-filter app=service filter=ShowSubscriberStatusTest",
      "expected": "Известный, неизвестный и неверный идентификаторы дают 200, 404 и 422; чтение не меняет состояние."
    },
    {
      "id": "CHECK-015",
      "kind": "tdd",
      "command": "make dev-test-filter app=service filter=BillingAuditTest",
      "expected": "Аудит по абоненту и дню объясняет исход, историю попыток и ссылки."
    },
    {
      "id": "CHECK-016",
      "kind": "tdd",
      "command": "make dev-test-filter app=service filter=SmsDeliveryTest",
      "expected": "Приветствие, прощание и квитанция имеют один intent на событие; при неоднозначности MT повтор исключён."
    },
    {
      "id": "CHECK-017",
      "kind": "tdd",
      "command": "make dev-test-filter app=service filter=DatabaseSeederTest",
      "expected": "Повторный seed сохраняет финансовый исход и отключение."
    },
    {
      "id": "CHECK-018",
      "kind": "tdd",
      "command": "make dev-test-filter app=service filter=CarrierConnectionTest",
      "expected": "Смена профиля и повтор старой demo Job исключают исходящий HTTP."
    }
  ],
  "skills": [
    {
      "id": "ponytail:ponytail",
      "applyAt": [
        "design",
        "refactor",
        "verification"
      ],
      "purpose": "Ограничить изменение проверяемыми сценариями подписки, оплаты и документации.",
      "expectedOutcome": "В реализации используются существующие модули, штатные зависимости и нужные для требования проверки."
    },
    {
      "id": "tdd",
      "applyAt": [
        "red",
        "green",
        "refactor",
        "verification"
      ],
      "purpose": "Зафиксировать наблюдение по публичной границе до реализации.",
      "expectedOutcome": "Один CHECK связывает ожидаемый RED, исправленный GREEN и повтор после рефакторинга."
    }
  ],
  "requirementIds": [
    "REQ-001",
    "REQ-002",
    "REQ-003",
    "REQ-004",
    "REQ-005",
    "REQ-007",
    "REQ-008",
    "REQ-009",
    "REQ-010"
  ],
  "acceptanceIds": [
    "AC-001",
    "AC-002",
    "AC-003",
    "AC-004",
    "AC-005",
    "AC-007",
    "AC-008",
    "AC-009",
    "AC-010"
  ]
}
```

## TASK-007 · Интеграция, воспроизводимость и документация

```json
{
  "id": "TASK-007",
  "stage": "002",
  "title": "Интеграция, воспроизводимость и документация",
  "objective": "Холодный запуск, два приложения, реальные HTTP, worker, десятисекундный планировщик, возврат после сбоя, STOP, seed и рестарт сохраняют финансовые гарантии и приватность.",
  "agentRole": "integration_writer",
  "executionMode": "writer",
  "dependsOn": [
    "TASK-004"
  ],
  "ownedPaths": [
    "DECISIONS.md",
    "Makefile",
    "README.md",
    "compose.yaml",
    "docs/COMMANDS.md",
    "docs/INFRASTRUCTURE.md",
    "docs/backend/API_CONTRACT.md",
    "docs/backend/ARCHITECTURE.md",
    "docs/backend/PHPDOC.md",
    "docs/backend/README.md",
    "docs/backend/TESTING.md",
    "docs/backend/domain-models.md",
    "docs/backend/model-business-evidence.md",
    "docs/backend/repositories.md",
    "docs/backend/seeders-and-factories.md",
    "frontend/content/docs/architecture/carrier.mdx",
    "frontend/content/docs/architecture/layers.mdx",
    "frontend/content/docs/development/seeding.mdx",
    "frontend/content/docs/index.mdx",
    "frontend/content/docs/scenarios/daily-charge.mdx",
    "frontend/content/docs/scenarios/notification.mdx",
    "frontend/content/docs/scenarios/opt-in.mdx",
    "frontend/content/docs/scenarios/opt-out.mdx",
    "frontend/content/docs/scenarios/status.mdx",
    "infra/billing-smoke.php",
    "infra/nginx/default.conf",
    "infra/php/Dockerfile",
    "infra/smoke.sh"
  ],
  "createPaths": [
    "infra/billing-smoke.php"
  ],
  "deletePaths": [],
  "verificationMode": "tdd",
  "checks": [
    {
      "id": "CHECK-019",
      "kind": "tdd",
      "command": "make dev-foundation-check",
      "expected": "Холодный запуск, два приложения, реальные HTTP, worker, десятисекундный планировщик, возврат после сбоя, STOP, seed и рестарт сохраняют финансовые гарантии и приватность."
    }
  ],
  "skills": [
    {
      "id": "ponytail:ponytail",
      "applyAt": [
        "design",
        "refactor",
        "verification"
      ],
      "purpose": "Ограничить изменение проверяемыми сценариями подписки, оплаты и документации.",
      "expectedOutcome": "В реализации используются существующие модули, штатные зависимости и нужные для требования проверки."
    },
    {
      "id": "tdd",
      "applyAt": [
        "red",
        "green",
        "refactor",
        "verification"
      ],
      "purpose": "Зафиксировать наблюдение по публичной границе до реализации.",
      "expectedOutcome": "Один CHECK связывает ожидаемый RED, исправленный GREEN и повтор после рефакторинга."
    }
  ],
  "requirementIds": [
    "REQ-001",
    "REQ-002",
    "REQ-003",
    "REQ-004",
    "REQ-005",
    "REQ-006",
    "REQ-007",
    "REQ-008",
    "REQ-009",
    "REQ-010"
  ],
  "acceptanceIds": [
    "AC-001",
    "AC-002",
    "AC-003",
    "AC-004",
    "AC-005",
    "AC-006",
    "AC-007",
    "AC-008",
    "AC-009",
    "AC-010"
  ]
}
```
