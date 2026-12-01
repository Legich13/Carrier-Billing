<?php

declare(strict_types=1);

namespace App\Models;

use Database\Factories\DailyDebitFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Название модели: DailyDebit.
 * Назначение: связывает один день оплаты с неизменным ключом и финансовым исходом.
 * Бизнес-процесс: подписка Daily Pass связывает один день оплаты с неизменным ключом и финансовым исходом.
 * Источник проверки: service/tests/Feature/Billing/DailyChargeTest.php.
 * Жизненный цикл: создаётся владельцем операции, сохраняется при перезапуске и сидировании.
 * Таблица: daily_debits.
 * Ключи: subscriber_id, billing_day и external_trx_id.
 * Связи модели: Subscriber через subscriber_id.
 *
 * @property int $id
 * @property int $subscriber_id
 * @property string $billing_day
 * @property string $external_trx_id
 * @property string $state
 * @property string $address
 * @property string $currency
 * @property string $amount
 * @property string|null $reference_id
 * @property string|null $next_at
 * @property int $attempt_count
 * @property bool $unknown_replayed
 * @property int $epoch
 */
final class DailyDebit extends Model
{
    /** @use HasFactory<DailyDebitFactory> */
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
