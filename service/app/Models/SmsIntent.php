<?php

declare(strict_types=1);

namespace App\Models;

use Database\Factories\SmsIntentFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Название модели: SmsIntent.
 * Назначение: сохраняет однократное намерение доставки сообщения и результат отправки.
 * Бизнес-процесс: подписка Daily Pass сохраняет однократное намерение доставки сообщения и результат отправки.
 * Источник проверки: service/tests/Feature/Messaging/SmsDeliveryTest.php.
 * Жизненный цикл: создаётся владельцем операции, сохраняется при перезапуске и сидировании.
 * Таблица: sms_intents.
 * Ключи: event_key и subscriber_id.
 * Связи модели: Subscriber через subscriber_id.
 *
 * @property int $id
 * @property int $subscriber_id
 * @property string $event_key
 * @property string $message
 * @property string $state
 * @property string $profile
 * @property string|null $claimed_at
 */
final class SmsIntent extends Model
{
    /** @use HasFactory<SmsIntentFactory> */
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
