<?php

declare(strict_types=1);

namespace App\Billing\DTO;

/** Одна разрешённая попытка суточной оплаты с ранее сохранённым ключом. */
final readonly class DebitRequestDTO
{
    public function __construct(
        public string $address,
        public string $key,
        public string $amount,
        public int $id,
        public int $sequence,
        public int $subscriberId,
        public bool $replayed,
        public string $currency,
    ) {}
}
