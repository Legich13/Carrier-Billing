<?php

declare(strict_types=1);

namespace App\Subscriptions\Infrastructure\Persistence;

use App\Models\Subscriber;
use App\Models\SubscriptionNotification;
use App\Subscriptions\DTO\SubscriberStatusDTO;
use App\Subscriptions\DTO\SubscriptionNotificationDTO;
use Illuminate\Support\Carbon;

/** Сохраняет согласие и барьеры абонента только в выбранном окружении. */
final readonly class SubscriberRepository
{
    // Сохраняем имя столбца существующих томов. Определяющим действием может быть opt-in или STOP.
    private const string LOCAL_COMMAND_STARTED_AT = 'opt_in_started_at';

    public function __construct(private string $profile, private string $scope) {}

    /** Находит или резервирует идентичность внутри удерживаемой блокировки абонента. */
    public function ensure(string $address): SubscriberStatusDTO
    {
        $row = Subscriber::query()->firstOrCreate(['address' => $address, 'profile' => $this->profile], ['account_scope' => $this->scope]);
        if ($this->unboundDemo($row)) {
            Subscriber::query()->whereKey($row->id)->whereNull('account_scope')->update(['account_scope' => $this->scope]);
        }

        return $this->view($row->refresh());
    }

    /** Устанавливает барьер неопределённой отправки opt-in до HTTP. */
    public function beginOptIn(int $id): void
    {
        Subscriber::query()->whereKey($id)->update([
            'opt_in_pending' => true,
            self::LOCAL_COMMAND_STARTED_AT => now('UTC')->format('Y-m-d H:i:s.uP'),
        ]);
    }

    /** Снимает ожидание после явного операторского отказа, сохраняя предыдущее согласие. */
    public function declineOptIn(int $id): void
    {
        Subscriber::query()->whereKey($id)->update(['opt_in_pending' => false]);
    }

    /** Фиксирует собственную версию нового согласия после подтверждения оператора. */
    public function activate(int $id): SubscriberStatusDTO
    {
        $row = Subscriber::query()->findOrFail($id);
        $row->update([
            'status' => 'ACTIVE', 'opt_in_pending' => false, 'stop_requested' => false, 'stop_confirmed' => false,
            'epoch' => $row->epoch + 1, 'last_event_at' => null, 'last_event_status' => null,
        ]);

        return $this->view($row);
    }

    /** Отзывает допуск до отправки оператору, сохраняя запрет при потере ответа. */
    public function block(SubscriberStatusDTO $subscriber): void
    {
        Subscriber::query()->whereKey($subscriber->id)->update([
            // Завершаем отдельную попытку согласия даже при потере ответа до первой активации.
            'epoch' => $subscriber->pending ? $subscriber->epoch + 1 : $subscriber->epoch,
            'status' => 'STOP_PENDING',
            'stop_requested' => true,
            'stop_confirmed' => false,
            'opt_in_pending' => false,
            self::LOCAL_COMMAND_STARTED_AT => now('UTC')->format('Y-m-d H:i:s.uP'),
        ]);
    }

    /** Запоминает подтверждённое отключение, чтобы повтор MO не отправлял второе прощание. */
    public function confirmStop(int $id): SubscriberStatusDTO
    {
        $row = Subscriber::query()->findOrFail($id);
        $row->update(['status' => 'INACTIVE', 'stop_confirmed' => true]);

        return $this->view($row);
    }

    /** Применяет новое событие в порядке времени и даёт отключению приоритет при равенстве. */
    public function recordEvent(SubscriberStatusDTO $subscriber, SubscriptionNotificationDTO $event): bool
    {
        $orderingTime = $this->recordDelivery($subscriber->id, $event);
        if ($orderingTime === null || ! in_array($event->status, ['REGISTERED', 'UNREGISTERED'], true)) {
            return false;
        }
        $row = Subscriber::query()->findOrFail($subscriber->id);
        $at = Carbon::parse($orderingTime);
        $registering = $event->status === 'REGISTERED';

        // Ожидающий opt-in ещё не имеет событий своей эпохи. ACTIVE со старым отзывом возможен на прежних томах.
        $previousEpoch = $row->opt_in_pending || $row->status === 'STOP_PENDING'
            || ($row->status === 'ACTIVE' && $row->last_event_status === 'UNREGISTERED');
        if (! $previousEpoch && $row->last_event_at !== null) {
            $previous = Carbon::parse($row->last_event_at);
            if ($at->lt($previous) || ($at->eq($previous) && $row->last_event_status === 'UNREGISTERED' && $registering)) {
                return false;
            }
        }
        // Отзывающее событие допускается при пересечении с локальной границей. Для согласия нужна доказанная новизна.
        $localCommandStartedAt = $row->opt_in_started_at;
        if ($localCommandStartedAt !== null && $at->lt(Carbon::parse($localCommandStartedAt))) {
            return false;
        }
        if ($registering && ! $row->opt_in_pending && ($row->stop_requested || $row->status === 'SUSPENDED')) {
            return false;
        }
        $newConsent = $registering && $row->status !== 'ACTIVE';
        $row->update([
            'status' => $registering ? 'ACTIVE' : 'INACTIVE',
            'stop_requested' => ! $registering && $row->stop_requested,
            'stop_confirmed' => ! $registering && $row->stop_requested,
            'epoch' => $newConsent ? $row->epoch + 1 : $row->epoch,
            'opt_in_pending' => false,
            'last_event_at' => $orderingTime,
            'last_event_status' => $event->status,
        ]);

        return true;
    }

    /** Запоминает интервал доставки под блокировкой абонента; точный повтор возвращает null. */
    private function recordDelivery(int $subscriberId, SubscriptionNotificationDTO $event): ?string
    {
        $oldKey = hash('sha256', json_encode([$this->profile, $event->address, $event->status, $event->at, $event->frequency, $event->version], JSON_THROW_ON_ERROR));
        $values = ['subscriber_id' => $subscriberId, 'status' => $event->status, 'event_at' => $event->at];
        if ($event->status !== 'UNREGISTERED') {
            $delivery = SubscriptionNotification::query()->firstOrCreate(['fingerprint' => $oldKey], $values);

            return $delivery->wasRecentlyCreated ? $event->orderAt : null;
        }

        $key = hash('sha256', 'withdrawal-v2:'.$oldKey.':'.$event->orderAt);
        if (SubscriptionNotification::query()->where('fingerprint', $key)->exists()) {
            return null;
        }
        $legacy = SubscriptionNotification::query()->where('fingerprint', $oldKey)->first();
        if ($legacy !== null) {
            // До обновления исходная точность отсутствовала. При первом касании допускаем самый широкий отзыв.
            $legacy->update(['fingerprint' => $key]);

            return $event->legacyWithdrawalUpperBound();
        }
        SubscriptionNotification::query()->create(['fingerprint' => $key] + $values);

        return $event->orderAt;
    }

    /** Возвращает типизированное состояние для действия, без передачи модели через границу слоя. */
    public function view(Subscriber $row): SubscriberStatusDTO
    {
        return new SubscriberStatusDTO($row->id, $row->address, $row->status, $row->profile, $row->epoch, $row->stop_requested, $row->stop_confirmed, $row->opt_in_pending, $row->account_scope === $this->scope || $this->unboundDemo($row));
    }

    private function unboundDemo(Subscriber $row): bool
    {
        return $row->is_demo && $row->account_scope === null && $row->profile === 'mock'
            && $row->status === 'INACTIVE' && $row->epoch === 0
            && ! $row->opt_in_pending && ! $row->stop_requested && ! $row->stop_confirmed;
    }
}
