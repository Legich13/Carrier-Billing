<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\DailyDebit;
use App\Models\DebitAttempt;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** Создаёт согласованный экземпляр DebitAttempt для сценария подписки.
 * @extends Factory<DebitAttempt>
 */
final class DebitAttemptFactory extends Factory
{
    /** @return array<string,mixed> */
    public function definition(): array
    {
        return ['daily_debit_id' => DailyDebit::factory(), 'external_trx_id' => (string) Str::uuid(), 'sequence' => 1, 'sent_at' => now('UTC')];
    }
}
