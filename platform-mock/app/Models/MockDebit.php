<?php

declare(strict_types=1);

namespace App\Models;

use Database\Factories\MockDebitFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Название модели: MockDebit.
 * Назначение: хранит результат каждого полученного запроса Direct Debit.
 * Бизнес-процесс: F3 сопоставляет результат запроса с фактическим исполнением.
 * Источник проверки: platform-mock/tests/Feature/Billing/DirectDebitTest.php.
 * Жизненный цикл: попытка записывается один раз, включая отказы и дубли.
 * Таблица: mock_debits.
 * Ключи: пара application_scope и external_trx_id уникальна при успехе, reference_id однозначно идентифицирует исполнение.
 * Связи модели: принадлежит получателю по subscriber_id.
 *
 * @property int $id
 * @property string $subscriber_id
 * @property string $external_trx_id
 * @property string $amount
 * @property string $status_code
 * @property ?string $reference_id
 */
final class MockDebit extends Model
{
    /** @use HasFactory<MockDebitFactory> */
    use HasFactory;

    protected $table = 'mock_debits';

    protected $guarded = [];

    /** Возвращает владельца записи операторского журнала.
     * @return BelongsTo<MockSubscription, $this>
     */
    public function subscription(): BelongsTo
    {
        return $this->belongsTo(MockSubscription::class, 'subscriber_id');
    }
}
