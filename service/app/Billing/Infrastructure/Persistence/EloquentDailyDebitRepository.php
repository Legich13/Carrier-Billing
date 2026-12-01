<?php

declare(strict_types=1);

namespace App\Billing\Infrastructure\Persistence;

use App\Billing\DTO\BillingAuditDTO;
use App\Billing\DTO\DebitAttemptDTO;
use App\Billing\DTO\DebitRequestDTO;
use App\Billing\DTO\DebitResultDTO;
use App\Models\DailyDebit;
use App\Models\DebitAttempt;
use App\Models\Subscriber;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

/** Хранит неизменное поручение и каждую отправку, принадлежащие одной подписке за день. */
final readonly class EloquentDailyDebitRepository
{
    public function __construct(private string $profile, private string $scope) {}

    /** Возвращает окружение, с которым публикуется задание. */
    public function profile(): string
    {
        return $this->profile;
    }

    /** Перебирает ID только действующих согласий без готового или отложенного дебета.
     * @return iterable<int>
     */
    public function eligible(string $day): iterable
    {
        DailyDebit::query()->whereIn('state', ['retry', 'sending'])->whereIn('subscriber_id', Subscriber::query()->select('id')->where('profile', $this->profile)->where('account_scope', '<>', $this->scope))->update(['state' => 'reconciliation', 'next_at' => null]);
        $rows = Subscriber::query()->where('account_scope', $this->scope)->where('status', 'ACTIVE')->where('stop_requested', false)->where('profile', $this->profile)
            ->whereNotExists(function (Builder $sub) use ($day): void {
                $sub->selectRaw('1')->from('daily_debits')->whereColumn('subscriber_id', 'subscribers.id')
                    ->where('billing_day', $day)->where(function (Builder $state): void {
                        $state->whereNotIn('state', ['retry', 'sending'])->orWhere('next_at', '>', now('UTC'));
                    });
            })->lazyById();
        foreach ($rows as $row) {
            yield $row->id;
        }
    }

    /** Проверяет владельца задания и допуск под общей блокировкой, фиксирует отправку до HTTP. */
    public function reserve(int $subscriberId, string $day, string $profile, string $amount): ?DebitRequestDTO
    {
        if ($profile !== $this->profile || $day !== now('UTC')->toDateString()) {
            return null;
        }
        $subscriber = Subscriber::query()->whereKey($subscriberId)->where('profile', $profile)->lockForUpdate()->first();
        if ($subscriber !== null && $subscriber->account_scope !== $this->scope) {
            DailyDebit::query()->where('subscriber_id', $subscriberId)->where('billing_day', $day)->whereIn('state', ['retry', 'sending'])->update(['state' => 'reconciliation', 'next_at' => null]);

            return null;
        }
        if ($subscriber === null || $subscriber->status !== 'ACTIVE' || $subscriber->stop_requested || ($subscriber->is_demo && $profile !== 'mock')) {
            return null;
        }
        $debit = DailyDebit::query()->firstOrCreate(['subscriber_id' => $subscriberId, 'billing_day' => $day],
            ['external_trx_id' => (string) Str::uuid(), 'epoch' => $subscriber->epoch, 'address' => $subscriber->address, 'amount' => $amount, 'currency' => 'XTS', 'state' => 'pending']);
        $debit->refresh();
        if (! in_array($debit->state, ['pending', 'retry', 'sending'], true) || ($debit->next_at !== null && Carbon::parse($debit->next_at)->gt(now('UTC')))) {
            return null;
        }
        if ($debit->epoch !== $subscriber->epoch) {
            $debit->update(['state' => $debit->state === 'sending' ? 'reconciliation' : 'skipped', 'next_at' => null]);

            return null;
        }
        $replay = $debit->state === 'sending';
        if ($debit->attempt_count >= 3 || ($replay && $debit->unknown_replayed)) {
            $debit->update(['state' => 'reconciliation', 'next_at' => null]);

            return null;
        }
        if ($replay) {
            DebitAttempt::query()->where('daily_debit_id', $debit->id)->whereNull('status_code')->update(['status_code' => 'transport_unknown']);
        }
        $sequence = $debit->attempt_count + 1;
        DebitAttempt::query()->create(['daily_debit_id' => $debit->id, 'sequence' => $sequence, 'external_trx_id' => $debit->external_trx_id, 'sent_at' => now('UTC')]);
        $debit->update(['attempt_count' => $sequence, 'state' => 'sending', 'unknown_replayed' => $replay || $debit->unknown_replayed, 'next_at' => now('UTC')->addSeconds(30)]);

        return new DebitRequestDTO($debit->address, $debit->external_trx_id, $debit->amount, $debit->id, $sequence, $subscriberId, $debit->unknown_replayed, $debit->currency);
    }

    /** Запоминает проверенный ответ и разрешает соответствующий исход в транзакции вызвавшего действия. */
    public function finish(DebitRequestDTO $attempt, DebitResultDTO $outcome, string $state, ?Carbon $next): void
    {
        DebitAttempt::query()->where('daily_debit_id', $attempt->id)->where('sequence', $attempt->sequence)
            ->update(['status_code' => $outcome->code, 'reference_id' => $outcome->referenceId]);
        DailyDebit::query()->whereKey($attempt->id)->update(['state' => $state, 'next_at' => $next, 'reference_id' => $outcome->referenceId]);
        if ($outcome->code === 'E1308') {
            Subscriber::query()->whereKey($attempt->subscriberId)->update(['status' => 'SUSPENDED']);
        }
    }

    /** Возвращает все исполненные попытки по абоненту и дате вместе с подтверждённой ссылкой. */
    public function audit(string $address, string $day): BillingAuditDTO
    {
        $sub = Subscriber::query()->where('address', $address)->where('profile', $this->profile)->first();
        $debit = $sub === null ? null : DailyDebit::query()->where('subscriber_id', $sub->id)->where('billing_day', $day)->first();
        if ($debit === null) {
            return new BillingAuditDTO($day, 'none', null, null, []);
        }
        $attempts = DebitAttempt::query()->where('daily_debit_id', $debit->id)->orderBy('sequence')->get()
            ->map(fn (DebitAttempt $a): DebitAttemptDTO => new DebitAttemptDTO($a->status_code, $a->external_trx_id, $a->reference_id, Carbon::parse($a->sent_at)->utc()->toIso8601String()))->values()->all();
        $state = $debit->state;
        if ($sub->account_scope !== $this->scope && in_array($state, ['sending', 'retry'], true)) {
            $state = 'reconciliation';
        }
        if ($state === 'sending' && ($day !== now('UTC')->toDateString() || $sub->status !== 'ACTIVE')) {
            $state = 'reconciliation';
        }
        if ($state === 'retry' && ($day !== now('UTC')->toDateString() || $sub->status !== 'ACTIVE')) {
            $state = 'expired';
        }

        return new BillingAuditDTO($day, $state, $debit->external_trx_id, $debit->reference_id, array_values($attempts), $debit->amount, $debit->currency);
    }
}
