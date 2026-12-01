<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\SmsIntent;
use App\Models\Subscriber;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** Создаёт согласованный экземпляр SmsIntent для сценария подписки.
 * @extends Factory<SmsIntent>
 */
final class SmsIntentFactory extends Factory
{
    /** @return array<string,mixed> */
    public function definition(): array
    {
        return ['subscriber_id' => Subscriber::factory(), 'profile' => 'mock', 'event_key' => (string) Str::uuid(), 'message' => 'Тест', 'state' => 'pending'];
    }
}
