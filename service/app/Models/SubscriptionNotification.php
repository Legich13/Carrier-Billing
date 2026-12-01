<?php

declare(strict_types=1);

namespace App\Models;

use Database\Factories\SubscriptionNotificationFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Название модели: SubscriptionNotification.
 * Назначение: помнит принятую доставку уведомления оператора после перезапуска.
 * Бизнес-процесс: подписка Daily Pass помнит принятую доставку уведомления оператора после перезапуска.
 * Источник проверки: service/tests/Feature/Subscriptions/SubscriptionNotificationTest.php.
 * Жизненный цикл: создаётся владельцем операции, сохраняется при перезапуске и сидировании.
 * Таблица: subscription_notifications.
 * Ключи: fingerprint и subscriber_id.
 * Связи модели: Subscriber через subscriber_id.
 *
 * @property int $id
 * @property int $subscriber_id
 * @property string $fingerprint
 * @property string $status
 * @property string $event_at
 */
final class SubscriptionNotification extends Model
{
    /** @use HasFactory<SubscriptionNotificationFactory> */
    use HasFactory;

    protected $guarded = [];

    /** Возвращает связанные записи процесса оплаты.
     * @return BelongsTo<Subscriber, $this>
     */
    public function subscriber(): BelongsTo
    {
        return $this->belongsTo(Subscriber::class, 'subscriber_id');
    }
}
