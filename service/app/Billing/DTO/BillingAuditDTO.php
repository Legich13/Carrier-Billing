<?php

declare(strict_types=1);

namespace App\Billing\DTO;

/** Финансовый ответ за день и упорядоченный журнал попыток. */
final readonly class BillingAuditDTO
{
    /** @param list<DebitAttemptDTO> $attempts */
    public function __construct(public string $billingDay, public string $status, public ?string $externalTrxId, public ?string $referenceId, public array $attempts, public ?string $amount = null, public ?string $currency = null) {}
}
