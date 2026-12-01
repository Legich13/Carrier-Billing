<?php

declare(strict_types=1);

namespace App\Subscriptions\Actions;

use App\Messaging\Contracts\SmsOutbox;
use App\Subscriptions\Contracts\SubscriberGuard;
use App\Subscriptions\DTO\SubscriptionNotificationDTO;
use App\Subscriptions\Infrastructure\Persistence\SubscriberRepository;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpKernel\Exception\ConflictHttpException;

/** Применяет уведомление оператора один раз и не инициирует оплату. */
final readonly class ApplyNotificationAction
{
    public function __construct(private SubscriberGuard $guard, private SubscriberRepository $subscribers, private SmsOutbox $sms) {}

    /** Фиксирует уведомление и состояние единой транзакцией в порядке допуска абонента. */
    public function execute(SubscriptionNotificationDTO $event): void
    {
        $this->guard->run(DB::transaction(fn () => $this->subscribers->ensure($event->address))->id, function () use ($event): void {
            DB::transaction(function () use ($event): void {
                $subscriber = $this->subscribers->ensure($event->address);
                if (! $subscriber->currentScope) {
                    throw new ConflictHttpException('Согласие принадлежит другому операторскому аккаунту.');
                }
                if (! $this->subscribers->recordEvent($subscriber, $event)) {
                    return;
                }
                $current = $this->subscribers->ensure($event->address);
                if ($subscriber->pending && $event->status === 'REGISTERED') {
                    $this->sms->enqueue($current->id, $current->profile, 'welcome:'.$current->id.':'.$current->epoch, 'Добро пожаловать в Daily Pass.');
                }
                if ($subscriber->stopped && ! $subscriber->stopConfirmed && $current->stopConfirmed) {
                    $this->sms->enqueue($current->id, $current->profile, 'goodbye:'.$current->id.':'.$current->epoch, 'Подписка Daily Pass отключена.');
                }
            });
        });
    }
}
