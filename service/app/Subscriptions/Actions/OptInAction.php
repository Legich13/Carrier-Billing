<?php

declare(strict_types=1);

namespace App\Subscriptions\Actions;

use App\Messaging\Contracts\SmsOutbox;
use App\Subscriptions\Contracts\CarrierSubscriptionGateway;
use App\Subscriptions\Contracts\SubscriberGuard;
use App\Subscriptions\DTO\SubscriberStatusDTO;
use App\Subscriptions\Infrastructure\Persistence\SubscriberRepository;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpKernel\Exception\ConflictHttpException;
use Symfony\Component\HttpKernel\Exception\ServiceUnavailableHttpException;

/** Запрашивает согласие один раз и связывает подтверждение с приветствием. */
final readonly class OptInAction
{
    public function __construct(private SubscriberGuard $guard, private SubscriberRepository $subscribers, private CarrierSubscriptionGateway $carrier, private SmsOutbox $sms) {}

    /** Повтор активной подписки не меняет эпоху и не посылает второй MT. */
    public function execute(string $address): SubscriberStatusDTO
    {
        return $this->guard->run(DB::transaction(fn () => $this->subscribers->ensure($address))->id, function () use ($address): SubscriberStatusDTO {
            $subscriber = DB::transaction(fn () => $this->subscribers->ensure($address));
            if (! $subscriber->currentScope) {
                throw new ConflictHttpException('Согласие принадлежит другому операторскому аккаунту.');
            }
            if ($subscriber->status === 'ACTIVE') {
                return $subscriber;
            }
            if ($subscriber->pending || ($subscriber->stopped && ! $subscriber->stopConfirmed)) {
                throw new ServiceUnavailableHttpException(null, 'Требуется подтверждение оператора.');
            }
            DB::transaction(fn () => $this->subscribers->beginOptIn($subscriber->id));
            $result = $this->carrier->change($address, true);
            if (! $result->confirmed) {
                if ($result->declined) {
                    DB::transaction(fn () => $this->subscribers->declineOptIn($subscriber->id));
                }

                throw new ServiceUnavailableHttpException(null, 'Подключение не подтверждено.');
            }

            return DB::transaction(function () use ($subscriber): SubscriberStatusDTO {
                $active = $this->subscribers->activate($subscriber->id);
                $this->sms->enqueue($active->id, $active->profile, 'welcome:'.$active->id.':'.$active->epoch, 'Добро пожаловать в Daily Pass.');

                return $active;
            });
        });
    }
}
