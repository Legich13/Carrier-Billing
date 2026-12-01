<?php

declare(strict_types=1);

namespace App\Subscriptions\DTO;

/** Подтверждение оператором конкретного действия регистрации или отключения. */
final readonly class SubscriptionResultDTO
{
    public function __construct(
        public bool $confirmed,
        public bool $declined,
    ) {}
}
