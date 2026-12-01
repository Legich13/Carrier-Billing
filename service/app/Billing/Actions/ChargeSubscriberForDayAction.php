<?php

declare(strict_types=1);

namespace App\Billing\Actions;

use App\Billing\Contracts\CarrierDebitGateway;
use App\Billing\Infrastructure\Persistence\EloquentDailyDebitRepository;
use App\Messaging\Contracts\SmsOutbox;
use App\Subscriptions\Contracts\SubscriberGuard;
use Illuminate\Support\Facades\DB;

/** Сериализует отправку дебета с STOP и сохраняет журнал на обеих сторонах вызова HTTP. */
final readonly class ChargeSubscriberForDayAction
{
    public function __construct(private SubscriberGuard $guard, private EloquentDailyDebitRepository $debits, private CarrierDebitGateway $carrier, private SmsOutbox $sms, private string $amount) {}

    /** Применяет политику трёх попыток, подтверждённые внешние эффекты и ограничение UTC-дня. */
    public function execute(int $subscriberId, string $day, string $profile): void
    {
        $this->guard->run($subscriberId, function () use ($subscriberId, $day, $profile): void {
            $amount = $this->amount;
            if (! preg_match('/\A(?:0|[1-9][0-9]{0,9})\.[0-9]{2}\z/', $amount) || $amount === '0.00') {
                throw new \InvalidArgumentException('Некорректная сумма ежедневного тарифа.');
            }
            $attempt = DB::transaction(fn () => $this->debits->reserve($subscriberId, $day, $profile, $amount));
            if ($attempt === null) {
                return;
            }
            $result = $this->carrier->debit($attempt);
            $state = 'reconciliation';
            $next = null;
            if ($result->code === 'S1000') {
                $state = 'succeeded';
            } elseif ($result->code === 'E1308') {
                $state = 'suspended';
            } elseif (in_array($result->code, ['E1326', 'E1318'], true)) {
                $state = 'expired';
                if ($attempt->sequence < 3 && ! $attempt->replayed) {
                    $minutes = $result->code === 'E1326' ? [30, 120] : [1, 5];
                    $next = now('UTC')->addMinutes($minutes[$attempt->sequence - 1]);
                    if ($next->toDateString() === $day) {
                        $state = 'retry';
                    } else {
                        $next = null;
                    }
                }
            } elseif ($result->code === 'transport_unknown' && ! $attempt->replayed && $attempt->sequence < 3) {
                $next = now('UTC')->addSeconds(30);
                if ($next->toDateString() === $day) {
                    $state = 'sending';
                } else {
                    $next = null;
                }
            }
            DB::transaction(function () use ($attempt, $result, $state, $next, $profile): void {
                $this->debits->finish($attempt, $result, $state, $next);
                if ($state === 'succeeded' && $result->referenceId !== null) {
                    $this->sms->enqueue($attempt->subscriberId, $profile, 'receipt:'.$attempt->id, 'Daily Pass: '.$attempt->amount.' '.$attempt->currency.'. Reference: '.$result->referenceId);
                }
            });
        });
    }
}
