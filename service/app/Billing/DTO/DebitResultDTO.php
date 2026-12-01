<?php

declare(strict_types=1);

namespace App\Billing\DTO;

/** Проверенный результат оператора либо локальная категория неопределённой доставки. */
final readonly class DebitResultDTO
{
    public function __construct(
        public string $code,
        public ?string $referenceId,
    ) {}
}
