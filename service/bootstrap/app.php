<?php

declare(strict_types=1);

use App\Console\Commands\AuditDailyPassCommand;
use App\Console\Commands\ChargeDailyPassCommand;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(api: __DIR__.'/../routes/api.php', commands: __DIR__.'/../routes/console.php', apiPrefix: '')
    ->withCommands([ChargeDailyPassCommand::class, AuditDailyPassCommand::class])
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->trimStrings(except: ['msisdn', 'subscriberId', 'sourceAddress', 'message', 'applicationId']);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(fn (Request $request): bool => $request->is('subscriptions/*', 'callbacks/*') || $request->expectsJson());
        $exceptions->report(function (QueryException $error): void {
            Log::error('Сбой хранилища Daily Pass.');
        })->stop();
    })
    ->create();
