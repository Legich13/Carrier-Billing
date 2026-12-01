<?php

declare(strict_types=1);

namespace App\Models;

use Database\Factories\MockSubscriptionFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Название модели: MockSubscription.
 * Назначение: идентифицирует получателя и сериализует изменение подписки у оператора.
 * Бизнес-процесс: F1 и F4 передают команды регистрации и отключения.
 * Источник проверки: platform-mock/tests/Feature/Subscriptions/CarrierSubscriptionTest.php.
 * Жизненный цикл: создаётся при первом контакте, последний статус меняется по запросу.
 * Таблица: mock_subscriptions.
 * Ключи: непрозрачный subscriber_id уникален.
 * Связи модели: имеет много дебетовых попыток и доставок MT.
 *
 * @property string $subscriber_id
 * @property ?string $status
 * @property int $registration_requests
 */
final class MockSubscription extends Model
{
    /** @use HasFactory<MockSubscriptionFactory> */
    use HasFactory;

    protected $table = 'mock_subscriptions';

    protected $guarded = [];

    protected $primaryKey = 'subscriber_id';

    public $incrementing = false;

    protected $keyType = 'string';

    /** Возвращает операторские попытки списания для этого идентификатора.
     * @return HasMany<MockDebit, $this>
     */
    public function debits(): HasMany
    {
        return $this->hasMany(MockDebit::class, 'subscriber_id');
    }

    /** Возвращает принятые MT-сообщения для этого идентификатора.
     * @return HasMany<MockSms, $this>
     */
    public function messages(): HasMany
    {
        return $this->hasMany(MockSms::class, 'subscriber_id');
    }
}
