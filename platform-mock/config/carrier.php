<?php

declare(strict_types=1);

return [
    'application_id' => env('CARRIER_APPLICATION_ID'),
    'password' => env('CARRIER_PASSWORD'),
    'driver' => env('CARRIER_DRIVER', 'mock'),
    'callback_base_url' => env('SERVICE_BASE_URL', 'http://gateway:8080'),
];
