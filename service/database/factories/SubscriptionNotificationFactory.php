<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Subscriber;
use App\Models\SubscriptionNotification;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** Создаёт согласованный экземпляр SubscriptionNotification для сценария подписки.
 * @extends Factory<SubscriptionNotification>
 */
final class SubscriptionNotificationFactory extends Factory
{
    /** @return array<string,mixed> */
    public function definition(): array
    {
        return ['subscriber_id' => Subscriber::factory(), 'fingerprint' => hash('sha256', (string) Str::uuid()), 'status' => 'REGISTERED', 'event_at' => now('UTC')];
    }
}
