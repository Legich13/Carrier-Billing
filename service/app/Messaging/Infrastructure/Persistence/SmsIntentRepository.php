<?php

declare(strict_types=1);

namespace App\Messaging\Infrastructure\Persistence;

use App\Jobs\Messaging\SendPendingSms;
use App\Messaging\Contracts\SmsOutbox;
use App\Messaging\DTO\SmsMessageDTO;
use App\Models\SmsIntent;
use App\Models\Subscriber;

/** Сохраняет состояние доставки MT и исключает повтор после неопределённой отправки. */
final readonly class SmsIntentRepository implements SmsOutbox
{
    public function __construct(private string $profile, private string $scope) {}

    /** Резервирует одно сообщение на событие с публикацией работы после транзакции. */
    public function enqueue(int $subscriberId, string $profile, string $key, string $message): void
    {
        $intent = SmsIntent::query()->firstOrCreate(['event_key' => $key], ['subscriber_id' => $subscriberId, 'profile' => $profile, 'message' => $message, 'state' => 'pending']);
        if ($intent->wasRecentlyCreated) {
            SendPendingSms::dispatch($intent->id, $profile)->afterCommit();
        }
    }

    /** Выбирает только необработанные ID своего окружения, застрявшие отправки оставляет для сверки.
     * @return list<int>
     */
    public function pending(): array
    {
        SmsIntent::query()->where('profile', $this->profile)->where('state', 'sending')->where('claimed_at', '<=', now('UTC')->subMinute())->update(['state' => 'unknown']);

        return array_values(SmsIntent::query()->where('profile', $this->profile)->where('state', 'pending')->whereIn('subscriber_id', Subscriber::query()->select('id')->where('account_scope', $this->scope))->orderBy('id')->get()->map(fn (SmsIntent $s): int => $s->id)->all());
    }

    /** Отмечает отправку до HTTP и возвращает адрес только воркеру текущего профиля. */
    public function claim(int $id, string $profile): ?SmsMessageDTO
    {
        if ($profile !== $this->profile) {
            return null;
        }
        $row = SmsIntent::query()->whereKey($id)->where('profile', $profile)->where('state', 'pending')->lockForUpdate()->first();
        if ($row === null) {
            return null;
        }
        $subscriber = Subscriber::query()->whereKey($row->subscriber_id)->where('profile', $profile)->first();
        if ($subscriber === null || $subscriber->account_scope !== $this->scope || ($subscriber->is_demo && $profile !== 'mock')) {
            return null;
        }
        $row->update(['state' => 'sending', 'claimed_at' => now('UTC')]);

        return new SmsMessageDTO($id, $subscriber->address, $row->message);
    }

    /** Запоминает подтверждение или неповторяемую неопределённость оператора. */
    public function finish(int $id, bool $confirmed): void
    {
        SmsIntent::query()->whereKey($id)->update(['state' => $confirmed ? 'sent' : 'unknown']);
    }

    /** Возвращает окружение потока подбора для безопасной повторной публикации. */
    public function profile(): string
    {
        return $this->profile;
    }
}
