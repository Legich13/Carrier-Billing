<?php

declare(strict_types=1);

namespace App\Jobs\Billing;

use App\Billing\Actions\ChargeSubscriberForDayAction;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

/** Переносит устойчивые внутренние ключи задания без адреса абонента и реквизитов. */
final class ChargeSubscriberForDay implements ShouldQueue
{
    use Queueable;

    public int $tries = 1;

    public int $timeout = 20;

    public function __construct(public int $subscriberId, public string $day, public string $profile) {}

    /** Передаёт управление прикладному действию, сохраняя диагностическую ошибку обезличенной. */
    public function handle(ChargeSubscriberForDayAction $action): void
    {
        try {
            $action->execute($this->subscriberId, $this->day, $this->profile);
        } catch (\Throwable) {
            throw new \RuntimeException('Не удалось завершить задание Daily Pass.');
        }
    }
}
