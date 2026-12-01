<?php

declare(strict_types=1);

namespace App\Jobs\Messaging;

use App\Messaging\Actions\DeliverSmsAction;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

/** Переносит устойчивые внутренние ключи задания без адреса абонента и реквизитов. */
final class SendPendingSms implements ShouldQueue
{
    use Queueable;

    public int $tries = 1;

    public int $timeout = 20;

    public function __construct(public int $id, public string $profile) {}

    /** Передаёт управление прикладному действию, сохраняя диагностическую ошибку обезличенной. */
    public function handle(DeliverSmsAction $action): void
    {
        try {
            $action->execute($this->id, $this->profile);
        } catch (\Throwable) {
            throw new \RuntimeException('Не удалось завершить задание Daily Pass.');
        }
    }
}
