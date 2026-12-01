<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Subscriber;
use Illuminate\Database\Eloquent\Factories\Factory;

/** Создаёт согласованный экземпляр Subscriber для сценария подписки.
 * @extends Factory<Subscriber>
 */
final class SubscriberFactory extends Factory
{
    /** @return array<string,mixed> */
    public function definition(): array
    {
        return ['address' => 'tel:'.random_int(100000000, 999999999).random_int(1000, 9999), 'profile' => 'mock', 'status' => 'ACTIVE'];
    }
}
