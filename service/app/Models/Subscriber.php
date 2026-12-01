<?php

declare(strict_types=1);

namespace App\Models;

use Database\Factories\SubscriberFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Название модели: Subscriber.
 * Назначение: владеет согласием абонента и локальным запретом после STOP.
 * Бизнес-процесс: подписка Daily Pass владеет согласием абонента и локальным запретом после STOP.
 * Источник проверки: service/tests/Feature/Subscriptions/OptInTest.php.
 * Жизненный цикл: создаётся владельцем операции, сохраняется при перезапуске и сидировании.
 * Таблица: subscribers.
 * Ключи: address, profile.
 * Связи модели: DailyDebit через subscriber_id.
 *
 * @property string|null $account_scope
 * @property string $address
 * @property int $id
 * @property string $status
 * @property string $profile
 * @property bool $is_demo
 * @property bool $stop_requested
 * @property bool $stop_confirmed
 * @property string|null $opt_in_started_at
 * @property bool $opt_in_pending
 * @property int $epoch
 * @property string|null $last_event_at
 * @property string|null $last_event_status
 */
final class Subscriber extends Model
{
    /** @use HasFactory<SubscriberFactory> */
    use HasFactory;

    protected $guarded = [];

    /** Возвращает связанные записи процесса оплаты.
     * @return HasMany<DailyDebit, $this>
     */
    public function dailyDebits(): HasMany
    {
        return $this->hasMany(DailyDebit::class, 'subscriber_id');
    }
}
