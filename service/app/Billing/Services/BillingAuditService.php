<?php

declare(strict_types=1);

namespace App\Billing\Services;

use App\Billing\DTO\BillingAuditDTO;
use App\Billing\Infrastructure\Persistence\EloquentDailyDebitRepository;

/** Предоставляет финансовую сверку по дню без выполнения новых операций у оператора. */
final readonly class BillingAuditService
{
    public function __construct(private EloquentDailyDebitRepository $debits) {}

    /** Возвращает финансовый статус, доказанную ссылку и все попытки выбранного дня. */
    public function find(string $address, string $day): BillingAuditDTO
    {
        return $this->debits->audit($address, $day);
    }
}
