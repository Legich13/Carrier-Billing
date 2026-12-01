<?php

declare(strict_types=1);

namespace App\Billing\Actions;

use App\Billing\Infrastructure\Persistence\EloquentDailyDebitRepository;
use App\Jobs\Billing\ChargeSubscriberForDay;

/** Подбирает абонентов текущего UTC-дня и отдаёт работу очереди без персональных данных. */
final readonly class DispatchDailyChargesAction
{
    public function __construct(private EloquentDailyDebitRepository $debits) {}

    /** Ищет как новые согласия, так и созревшие повторы после рестарта процесса. */
    public function execute(): void
    {
        $day = now('UTC')->toDateString();
        foreach ($this->debits->eligible($day) as $id) {
            ChargeSubscriberForDay::dispatch($id, $day, $this->debits->profile())->afterCommit();
        }
    }
}
