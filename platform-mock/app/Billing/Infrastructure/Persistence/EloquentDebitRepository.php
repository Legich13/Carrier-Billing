<?php

declare(strict_types=1);

namespace App\Billing\Infrastructure\Persistence;

use App\Billing\DTO\DirectDebitDTO;
use App\Billing\DTO\DirectDebitResultDTO;
use App\Models\MockDebit;
use App\Models\MockDebitSetting;
use App\Models\MockSubscription;
use Illuminate\Support\Str;

/** Единственный журнал Direct Debit в базе mock. Реальный дебет идентифицирует уникальный успешный ключ. */
final class EloquentDebitRepository
{
    /** Удерживает строки абонента и настройки до коммита Action, чтобы дубликат и STOP видели единый порядок. */
    public function record(DirectDebitDTO $request): DirectDebitResultDTO
    {
        MockSubscription::query()->insertOrIgnore(['subscriber_id' => $request->subscriberId, 'created_at' => now(), 'updated_at' => now()]);
        $subscriber = MockSubscription::query()->lockForUpdate()->findOrFail($request->subscriberId);
        $setting = MockDebitSetting::query()->where('name', 'daily')->lockForUpdate()->firstOrFail();
        $charged = MockDebit::query()
            ->where('application_scope', $request->applicationScope)
            ->where('external_trx_id', $request->externalTrxId)
            ->where('status_code', 'S1000')
            ->exists();
        $code = match (true) {
            $charged => 'E1337',
            $subscriber->status === 'UNREGISTERED' => 'E1308',
            default => $setting->status_code,
        };
        $reference = $code === 'S1000' ? (string) Str::uuid() : null;
        $attempt = MockDebit::query()->create([
            'subscriber_id' => $request->subscriberId,
            'application_scope' => $request->applicationScope,
            'external_trx_id' => $request->externalTrxId,
            'status_code' => $code,
            'reference_id' => $reference,
            'amount' => $request->amount,
        ]);

        return new DirectDebitResultDTO($code, $request->externalTrxId, (string) $attempt->id, $reference, now()->toIso8601String());
    }

    /** Сохраняет выбранный ответ демооператора до следующего ручного переключения. */
    public function configure(string $code): void
    {
        MockDebitSetting::query()->updateOrCreate(['name' => 'daily'], ['status_code' => $code]);
    }

    /** Возвращает число попыток одного адресата из неизменяемого журнала. */
    public function countAttempts(string $subscriberId): int
    {
        return MockDebit::query()->where('subscriber_id', $subscriberId)->count();
    }

    /** Читает квитанционные ссылки только фактических дебетов по порядку попыток.
     * @return list<string>
     */
    public function references(string $subscriberId): array
    {
        return array_values(MockDebit::query()->where('subscriber_id', $subscriberId)->where('status_code', 'S1000')->orderBy('id')->get()
            ->map(static fn (MockDebit $debit): string => (string) $debit->reference_id)->all());
    }
}
