<?php

declare(strict_types=1);

namespace App\Subscriptions\Actions;

use App\Subscriptions\DTO\SubscriptionResultDTO;
use App\Subscriptions\DTO\SubscriptionSendDTO;
use App\Subscriptions\Infrastructure\Persistence\EloquentSubscriptionRepository;
use Illuminate\Support\Facades\DB;

/** Применяет регистрацию и отключение в операторской базе. */
final readonly class RecordSubscriptionAction
{
    public function __construct(private EloquentSubscriptionRepository $subscriptions) {}

    /** Возвращает подтверждение после фиксации нового состояния абонента. */
    public function execute(SubscriptionSendDTO $request): SubscriptionResultDTO
    {
        return DB::transaction(fn (): SubscriptionResultDTO => $this->subscriptions->apply($request));
    }
}
