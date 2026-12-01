<?php

declare(strict_types=1);

namespace App\Billing\DTO;

/** Сохраняет непрозрачный адрес абонента, клиентский ключ и строковую сумму одного запроса F3. */
final readonly class DirectDebitDTO
{
    public function __construct(
        public string $applicationScope,
        public string $subscriberId,
        public string $externalTrxId,
        public string $amount,
    ) {}
}
