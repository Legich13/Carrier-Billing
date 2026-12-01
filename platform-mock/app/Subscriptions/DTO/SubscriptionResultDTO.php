<?php

declare(strict_types=1);

namespace App\Subscriptions\DTO;

/** Возвращает подтверждённый оператором статус и идентификатор запроса регистрации. */
final readonly class SubscriptionResultDTO
{
    public function __construct(
        public string $subscriptionStatus,
        public string $requestId,
    ) {}
}
