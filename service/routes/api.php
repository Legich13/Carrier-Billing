<?php

declare(strict_types=1);

use App\Http\Controllers\Api\Messaging\ReceiveSmsController;
use App\Http\Controllers\Api\Subscriptions\OptInController;
use App\Http\Controllers\Api\Subscriptions\ShowSubscriberStatusController;
use App\Http\Controllers\Api\Subscriptions\SubscriptionNotificationController;
use App\Http\Controllers\HealthController;
use Illuminate\Support\Facades\Route;

Route::get('/up', HealthController::class)->name('service.health');

Route::post('/subscriptions/opt-in', OptInController::class);
Route::post('/subscriptions/status', ShowSubscriberStatusController::class);
Route::post('/callbacks/subscription', SubscriptionNotificationController::class);
Route::post('/callbacks/sms', ReceiveSmsController::class);
