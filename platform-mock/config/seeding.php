<?php

declare(strict_types=1);

use Database\Seeders\MockDebitSettingSeeder;

return [
    'required' => [MockDebitSettingSeeder::class],
    'demo' => [],
    'demo_enabled' => env('SEED_DEMO_DATA'),
];
