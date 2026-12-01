<?php

declare(strict_types=1);

namespace App\Models;

use Database\Factories\MockSmsFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Название модели: MockSms.
 * Назначение: хранит одно принятое MT-сообщение для одного адресата.
 * Бизнес-процесс: F1, F3 и F4 показывают приветствие, квитанцию и прощание.
 * Источник проверки: platform-mock/tests/Feature/Messaging/CarrierMessagingTest.php.
 * Жизненный цикл: строка появляется при приёме оператором MT, сидирование её сохраняет.
 * Таблица: mock_sms.
 * Ключи: id различает сообщения для одного получателя.
 * Связи модели: принадлежит получателю по subscriber_id.
 *
 * @property int $id
 * @property string $subscriber_id
 * @property string $message
 */
final class MockSms extends Model
{
    /** @use HasFactory<MockSmsFactory> */
    use HasFactory;

    protected $table = 'mock_sms';

    protected $guarded = [];

    /** Возвращает владельца записи операторского журнала.
     * @return BelongsTo<MockSubscription, $this>
     */
    public function subscription(): BelongsTo
    {
        return $this->belongsTo(MockSubscription::class, 'subscriber_id');
    }
}
