<?php

declare(strict_types=1);

namespace App\Providers;

use App\Billing\Actions\ChargeSubscriberForDayAction;
use App\Billing\Contracts\CarrierConnection;
use App\Billing\Contracts\CarrierDebitGateway;
use App\Billing\Infrastructure\Http\Assignment\CarrierHttpClient;
use App\Billing\Infrastructure\Persistence\EloquentDailyDebitRepository;
use App\Messaging\Contracts\CarrierSmsGateway;
use App\Messaging\Contracts\SmsOutbox;
use App\Messaging\Infrastructure\Http\Assignment\HttpCarrierSmsGateway;
use App\Messaging\Infrastructure\Persistence\SmsIntentRepository;
use App\Subscriptions\Contracts\CarrierSubscriptionGateway;
use App\Subscriptions\Contracts\SubscriberGuard;
use App\Subscriptions\Infrastructure\Persistence\PostgresSubscriberGuard;
use App\Subscriptions\Infrastructure\Persistence\SubscriberRepository;
use App\Subscriptions\Infrastructure\Persistence\SubscriberStatusReadRepository;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Http\Client\Factory;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\ServiceProvider;
use InvalidArgumentException;

/** Привязывает контракт биллинга к адаптеру поставщика и выбранному окружению подключения. */
final class CarrierServiceProvider extends ServiceProvider
{
    /** Регистрирует ленивую привязку. Сетевой запрос выполняет только потребитель диагностики. */
    public function register(): void
    {
        $this->app->bind(SubscriberGuard::class, PostgresSubscriberGuard::class);
        $this->app->bind(SmsOutbox::class, SmsIntentRepository::class);
        foreach ([
            CarrierSubscriptionGateway::class => 'subscription',
            CarrierDebitGateway::class => 'debit',
            CarrierSmsGateway::class => 'sms',
        ] as $contract => $operation) {
            $this->app->bind($contract, function (Application $app) use ($contract, $operation): object {
                $class = Config::get('carrier.operations.'.Config::string('carrier.adapter').'.'.$operation);
                if (! is_string($class) || ! is_subclass_of($class, $contract)) {
                    throw new InvalidArgumentException('Неизвестный операторский адаптер операции.');
                }
                $instance = $app->make($class);
                if (! $instance instanceof $contract) {
                    throw new InvalidArgumentException('Несовместимый операторский адаптер.');
                }

                return $instance;
            });
        }
        $this->app->bind(CarrierHttpClient::class, function (Application $app): CarrierHttpClient {
            // Validate the profile through the same registration as the diagnostic connection.
            $app->make(CarrierConnection::class);
            $prefix = 'carrier.'.Config::string('carrier.driver').'.';

            return new CarrierHttpClient($app->make(Factory::class), rtrim(Config::string($prefix.'base_url'), '/'), Config::string($prefix.'application_id'), Config::string($prefix.'password'));
        });
        $this->app->when(HttpCarrierSmsGateway::class)->needs('$shortcode')->give(fn (): string => Config::string('carrier.shortcode'));
        $this->app->when(ChargeSubscriberForDayAction::class)->needs('$amount')->give(fn (): string => Config::string('carrier.daily_amount'));
        $this->app->when([
            SubscriberRepository::class,
            SubscriberStatusReadRepository::class,
            EloquentDailyDebitRepository::class,
            SmsIntentRepository::class,
        ])->needs('$profile')->give(fn (): string => Config::string('carrier.driver'));
        $this->app->when([SubscriberRepository::class, EloquentDailyDebitRepository::class, SmsIntentRepository::class])->needs('$scope')->give(function (): string {
            $driver = Config::string('carrier.driver');
            $url = Config::string("carrier.$driver.base_url");
            $parts = parse_url($url);
            if (! is_array($parts) || ! isset($parts['scheme'],$parts['host'])) {
                throw new InvalidArgumentException('Некорректный адрес оператора.');
            }
            $scheme = strtolower($parts['scheme']);

            return hash('sha256', json_encode([$driver, $scheme, strtolower($parts['host']), $parts['port'] ?? ($scheme === 'https' ? 443 : 80), rtrim($parts['path'] ?? '', '/'), Config::string("carrier.$driver.application_id")], JSON_THROW_ON_ERROR));
        });
        $this->app->bind(CarrierConnection::class, function (Application $app): CarrierConnection {
            $profile = Config::string('carrier.driver');
            if (! in_array($profile, ['mock', 'operator'], true)) {
                throw new InvalidArgumentException('Неизвестный профиль carrier.driver.');
            }

            $adapter = Config::array('carrier.adapters')[Config::string('carrier.adapter')] ?? null;
            if (! is_string($adapter) || ! is_subclass_of($adapter, CarrierConnection::class)) {
                throw new InvalidArgumentException('Неизвестный адаптер carrier.adapter.');
            }

            $baseUrl = Config::get("carrier.$profile.base_url");
            $schemes = $profile === 'operator' ? ['https'] : ['http', 'https'];
            if (! is_string($baseUrl) || ! filter_var($baseUrl, FILTER_VALIDATE_URL)
                || ! in_array(parse_url($baseUrl, PHP_URL_SCHEME), $schemes, true)
                || parse_url($baseUrl, PHP_URL_USER) !== null || parse_url($baseUrl, PHP_URL_QUERY) !== null
                || parse_url($baseUrl, PHP_URL_FRAGMENT) !== null) {
                throw new InvalidArgumentException("Проверьте carrier.$profile.base_url.");
            }

            foreach (['application_id', 'password'] as $field) {
                $value = Config::get("carrier.$profile.$field");
                if (! is_string($value) || trim($value) === '') {
                    throw new InvalidArgumentException("Не задано carrier.$profile.$field.");
                }
            }

            $connection = $app->make($adapter, ['baseUrl' => rtrim($baseUrl, '/')]);
            if (! $connection instanceof CarrierConnection) {
                throw new InvalidArgumentException('Привязка адаптера должна возвращать CarrierConnection.');
            }

            return $connection;
        });
    }
}
