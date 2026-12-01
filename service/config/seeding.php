<?php

declare(strict_types=1);
use Database\Seeders\DemoSubscriberSeeder;

return [
    'required' => [],
    'demo' => [DemoSubscriberSeeder::class],
    'demo_enabled' => env('SEED_DEMO_DATA'),
];
