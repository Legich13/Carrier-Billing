<?php

declare(strict_types=1);

namespace App\Models;

use Database\Factories\DebitAttemptFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Название модели: DebitAttempt.
 * Назначение: фиксирует каждую разрешённую отправку до обращения к оператору.
 * Бизнес-процесс: подписка Daily Pass фиксирует каждую разрешённую отправку до обращения к оператору.
 * Источник проверки: service/tests/Feature/Billing/BillingAuditTest.php.
 * Жизненный цикл: создаётся владельцем операции, сохраняется при перезапуске и сидировании.
 * Таблица: debit_attempts.
 * Ключи: daily_debit_id и sequence.
 * Связи модели: DailyDebit через daily_debit_id.
 *
 * @property int $id
 * @property int $daily_debit_id
 * @property int $sequence
 * @property string|null $status_code
 * @property string $external_trx_id
 * @property string|null $reference_id
 * @property string $sent_at
 */
final class DebitAttempt extends Model
{
    /** @use HasFactory<DebitAttemptFactory> */
    use HasFactory;

    protected $guarded = [];

    /** Возвращает связанные записи процесса оплаты.
     * @return BelongsTo<DailyDebit, $this>
     */
    public function dailyDebit(): BelongsTo
    {
        return $this->belongsTo(DailyDebit::class, 'daily_debit_id');
    }
}
