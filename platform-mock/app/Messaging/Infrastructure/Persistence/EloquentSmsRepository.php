<?php

declare(strict_types=1);

namespace App\Messaging\Infrastructure\Persistence;

use App\Messaging\DTO\SendSmsDTO;
use App\Models\MockSms;
use App\Models\MockSubscription;

/** Записывает факт получения оператором каждого MT по его точному адресу. */
final class EloquentSmsRepository
{
    /** Принимает сообщение всем указанным абонентам внутри транзакции вызывающего Action. */
    public function record(SendSmsDTO $request): void
    {
        foreach ($request->destinations as $address) {
            MockSubscription::query()->insertOrIgnore(['subscriber_id' => $address, 'created_at' => now(), 'updated_at' => now()]);
            MockSms::query()->create(['subscriber_id' => $address, 'message' => $request->message]);
        }
    }

    /** Возвращает принятые SMS в порядке записи без выдачи адреса в журнале демо.
     * @return list<string>
     */
    public function messages(string $subscriberId): array
    {
        return array_values(MockSms::query()->where('subscriber_id', $subscriberId)->orderBy('id')->get()
            ->map(static fn (MockSms $sms): string => $sms->message)->all());
    }
}
