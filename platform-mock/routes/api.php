<?php

declare(strict_types=1);

use App\Http\Controllers\Api\Billing\DirectDebitController;
use App\Http\Controllers\Api\Messaging\SendSmsController;
use App\Http\Controllers\Api\Subscriptions\SubscriptionSendController;
use App\Http\Controllers\HealthController;
use Illuminate\Support\Facades\Route;

Route::get('/up', HealthController::class)->name('platform-mock.health');
Route::post('/subscription/send', SubscriptionSendController::class)->name('platform-mock.subscription.send');
Route::post('/sms/send', SendSmsController::class)->name('platform-mock.sms.send');
Route::post('/caas/direct/debit', DirectDebitController::class)->name('platform-mock.debit');
