<?php

declare(strict_types=1);

namespace App\Subscriptions\Infrastructure\Persistence;

use App\Models\MockSubscription;
use App\Subscriptions\DTO\SubscriptionResultDTO;
use App\Subscriptions\DTO\SubscriptionSendDTO;
use Illuminate\Support\Str;

/** Хранит последнее операторское состояние по исходному идентификатору и счётчик вызовов регистрации. */
final class EloquentSubscriptionRepository
{
    /** Записывает действие под той же блокировкой абонента, которая упорядочивает его оплату и отключение. */
    public function apply(SubscriptionSendDTO $request): SubscriptionResultDTO
    {
        MockSubscription::query()->insertOrIgnore(['subscriber_id' => $request->subscriberId, 'created_at' => now(), 'updated_at' => now()]);
        $subscriber = MockSubscription::query()->lockForUpdate()->findOrFail($request->subscriberId);
        $status = $request->action === '1' ? 'REGISTERED' : 'UNREGISTERED';
        $subscriber->status = $status;
        if ($request->action === '1') {
            $subscriber->registration_requests++;
        }
        $subscriber->save();

        return new SubscriptionResultDTO($status, (string) Str::uuid());
    }

    /** Показывает последнее подтверждение и число реальных вызовов регистрации для демооператора.
     * @return array{subscriptionStatus:?string,registrationRequests:int}
     */
    public function status(string $subscriberId): array
    {
        $subscriber = MockSubscription::query()->find($subscriberId);

        return ['subscriptionStatus' => $subscriber?->status, 'registrationRequests' => $subscriber->registration_requests ?? 0];
    }
}
