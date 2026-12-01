<?php

declare(strict_types=1);

namespace App\Providers;

use App\Subscriptions\Contracts\ServiceCallbackGateway;
use App\Subscriptions\Infrastructure\Http\Assignment\HttpServiceCallbackGateway;
use Dedoc\Scramble\Scramble;
use Illuminate\Contracts\Debug\ExceptionHandler;
use Illuminate\Database\QueryException;
use Illuminate\Http\Client\Factory;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\ServiceProvider;

final class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(ServiceCallbackGateway::class, static fn (): HttpServiceCallbackGateway => new HttpServiceCallbackGateway(
            app(Factory::class), rtrim(Config::string('carrier.callback_base_url'), '/'), Config::string('carrier.application_id'),
        ));
    }

    public function boot(): void
    {
        // В локальном CLI Collision оборачивает обработчик Laravel и передаёт ему вызов reportable().
        $this->callAfterResolving(ExceptionHandler::class, static function (ExceptionHandler $handler): void {
            $handler->reportable(static function (QueryException $error): bool {
                $code = (string) $error->getCode();
                Log::error('Сбой хранилища оператора.', ['sqlstate' => preg_match('/\A[0-9A-Z]{5}\z/', $code) === 1 ? $code : 'unknown']);

                return false;
            });
        });

        Scramble::configure()->expose(ui: 'scalar', document: 'api/docs/openapi.json');
    }
}
