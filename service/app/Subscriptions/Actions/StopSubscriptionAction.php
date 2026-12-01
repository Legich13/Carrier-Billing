<?php

declare(strict_types=1);

namespace App\Subscriptions\Actions;

use App\Messaging\Contracts\SmsOutbox;
use App\Subscriptions\Contracts\CarrierSubscriptionGateway;
use App\Subscriptions\Contracts\SubscriberGuard;
use App\Subscriptions\Infrastructure\Persistence\SubscriberRepository;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpKernel\Exception\ConflictHttpException;
use Symfony\Component\HttpKernel\Exception\ServiceUnavailableHttpException;

/** Прерывает допуск к дебету до внешнего отключения, затем выпускает одно прощание. */
final readonly class StopSubscriptionAction
{
    public function __construct(private SubscriberGuard $guard, private SubscriberRepository $subscribers, private CarrierSubscriptionGateway $carrier, private SmsOutbox $sms) {}

    /** Повторяет только неподтверждённое отключение без возобновления платежей. */
    public function execute(string $address): void
    {
        $this->guard->run(DB::transaction(fn () => $this->subscribers->ensure($address))->id, function () use ($address): void {
            $subscriber = DB::transaction(fn () => $this->subscribers->ensure($address));
            if (! $subscriber->currentScope) {
                throw new ConflictHttpException('Согласие принадлежит другому операторскому аккаунту.');
            }
            if ($subscriber->stopConfirmed && ! $subscriber->pending) {
                return;
            }
            if (! $subscriber->stopped || $subscriber->pending) {
                DB::transaction(fn () => $this->subscribers->block($subscriber));
            }
            if (! $this->carrier->change($address, false)->confirmed) {
                throw new ServiceUnavailableHttpException(null, 'Отключение не подтверждено.');
            }
            DB::transaction(function () use ($subscriber): void {
                $confirmed = $this->subscribers->confirmStop($subscriber->id);
                $this->sms->enqueue($confirmed->id, $confirmed->profile, 'goodbye:'.$confirmed->id.':'.$confirmed->epoch, 'Подписка Daily Pass отключена.');
            });
        });
    }
}
