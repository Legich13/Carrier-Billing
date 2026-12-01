<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\MockSubscription;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @extends Factory<MockSubscription> */
final class MockSubscriptionFactory extends Factory
{
    protected $model = MockSubscription::class;

    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'subscriber_id' => (string) Str::uuid(),
            'status' => 'REGISTERED',
        ];
    }
}
