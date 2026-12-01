<?php

declare(strict_types=1);

use App\Billing\Infrastructure\Http\Assignment\HttpCarrierConnection;
use App\Billing\Infrastructure\Http\Assignment\HttpCarrierDebitGateway;
use App\Messaging\Infrastructure\Http\Assignment\HttpCarrierSmsGateway;
use App\Subscriptions\Infrastructure\Http\Assignment\HttpCarrierSubscriptionGateway;

return [
    'daily_amount' => env('DAILY_PASS_FEE', '5.00'),
    'shortcode' => env('CARRIER_SHORTCODE', 'DailyPass'),
    'operations' => ['assignment' => [
        'subscription' => HttpCarrierSubscriptionGateway::class,
        'debit' => HttpCarrierDebitGateway::class,
        'sms' => HttpCarrierSmsGateway::class,
    ]],
    'driver' => env('CARRIER_DRIVER', 'mock'),
    'adapter' => env('CARRIER_ADAPTER', 'assignment'),
    'adapters' => ['assignment' => HttpCarrierConnection::class],
    'mock' => [
        'base_url' => env('CARRIER_BASE_URL', 'http://gateway:8081'),
        'application_id' => env('CARRIER_APPLICATION_ID'),
        'password' => env('CARRIER_PASSWORD'),
    ],
    'operator' => [
        'base_url' => env('CARRIER_OPERATOR_BASE_URL'),
        'application_id' => env('CARRIER_OPERATOR_APPLICATION_ID'),
        'password' => env('CARRIER_OPERATOR_PASSWORD'),
    ],
];
