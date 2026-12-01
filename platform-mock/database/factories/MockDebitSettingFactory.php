<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\MockDebitSetting;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @extends Factory<MockDebitSetting> */
final class MockDebitSettingFactory extends Factory
{
    protected $model = MockDebitSetting::class;

    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'name' => (string) Str::uuid(),
            'status_code' => 'S1000',
        ];
    }
}
