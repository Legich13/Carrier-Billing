<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\DailyDebit;
use App\Models\Subscriber;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** Создаёт согласованный экземпляр DailyDebit для сценария подписки.
 * @extends Factory<DailyDebit>
 */
final class DailyDebitFactory extends Factory
{
    /** @return array<string,mixed> */
    public function definition(): array
    {
        return ['subscriber_id' => Subscriber::factory(), 'billing_day' => now('UTC')->toDateString(), 'external_trx_id' => (string) Str::uuid(), 'epoch' => 1, 'amount' => '5.00', 'address' => 'fixture-alias', 'currency' => 'XTS', 'state' => 'pending'];
    }
}
