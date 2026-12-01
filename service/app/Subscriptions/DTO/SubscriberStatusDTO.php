<?php

declare(strict_types=1);

namespace App\Subscriptions\DTO;

/** Снимок подписки для выбора перехода и ответа абоненту. */
final readonly class SubscriberStatusDTO
{
    public function __construct(
        public int $id,
        public string $address,
        public string $status,
        public string $profile,
        public int $epoch,
        public bool $stopped,
        public bool $stopConfirmed,
        public bool $pending,
        public bool $currentScope,
    ) {}
}
