<?php

declare(strict_types=1);

namespace App\Subscriptions\DTO;

/** Передаёт цель регистрации и операторский идентификатор без разбора номера. */
final readonly class SubscriptionSendDTO
{
    public function __construct(
        public string $subscriberId,
        public string $action,
    ) {}
}
