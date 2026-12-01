<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\MockSms;
use App\Models\MockSubscription;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<MockSms> */
final class MockSmsFactory extends Factory
{
    protected $model = MockSms::class;

    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'subscriber_id' => MockSubscription::factory(),
            'message' => 'SMS',
        ];
    }
}
