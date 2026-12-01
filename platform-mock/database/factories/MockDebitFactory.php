<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\MockDebit;
use App\Models\MockSubscription;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @extends Factory<MockDebit> */
final class MockDebitFactory extends Factory
{
    protected $model = MockDebit::class;

    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'subscriber_id' => MockSubscription::factory(),
            'application_scope' => hash('sha256', 'factory'),
            'external_trx_id' => (string) Str::uuid(),
            'status_code' => 'S1000',
            'reference_id' => (string) Str::uuid(),
            'amount' => '5.00',
        ];
    }
}
