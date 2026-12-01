<?php

declare(strict_types=1);

namespace App\Billing\DTO;

/** Сообщает доказанный оператором исход попытки и ссылку только для подтверждённого исполнения. */
final readonly class DirectDebitResultDTO
{
    public function __construct(
        public string $statusCode,
        public string $externalTrxId,
        public string $internalTrxId,
        public ?string $referenceId,
        public string $timeStamp,
    ) {}
}
