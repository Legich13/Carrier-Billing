<?php

declare(strict_types=1);

namespace App\Billing\DTO;

/** Запись одной отправки с её временем и доступным подтверждением. */
final readonly class DebitAttemptDTO
{
    public function __construct(
        public ?string $statusCode,
        public string $externalTrxId,
        public ?string $referenceId,
        public string $timestamp,
    ) {}
}
