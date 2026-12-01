<?php

declare(strict_types=1);

namespace App\Subscriptions\Infrastructure\Http\Assignment;

use App\Billing\Infrastructure\Http\Assignment\CarrierHttpClient;
use App\Subscriptions\Contracts\CarrierSubscriptionGateway;
use App\Subscriptions\DTO\SubscriptionResultDTO;

/** Реализует регистрацию и отключение по wire-контракту subscription/send. */
final readonly class HttpCarrierSubscriptionGateway implements CarrierSubscriptionGateway
{
    public function __construct(private CarrierHttpClient $client) {}

    /** Проверяет идентификатор приложения для входящего уведомления. */
    public function accepts(string $applicationId): bool
    {
        return $this->client->accepts($applicationId);
    }

    /** Сверяет требуемое операторское состояние и код S1000. */
    public function change(string $address, bool $activate): SubscriptionResultDTO
    {
        $result = $this->client->post('/subscription/send', ['subscriberId' => $address, 'action' => $activate ? '1' : '0', 'version' => '1.0']);

        return new SubscriptionResultDTO(($result['statusCode'] ?? null) === 'S1000' && ($result['subscriptionStatus'] ?? null) === ($activate ? 'REGISTERED' : 'UNREGISTERED'),
            is_string($result['statusCode'] ?? null) && preg_match('/^E[0-9]{4}$/D', $result['statusCode']) === 1);
    }
}
