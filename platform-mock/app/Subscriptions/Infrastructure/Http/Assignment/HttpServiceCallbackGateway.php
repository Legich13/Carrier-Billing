<?php

declare(strict_types=1);

namespace App\Subscriptions\Infrastructure\Http\Assignment;

use App\Subscriptions\Contracts\ServiceCallbackGateway;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Factory;

/** Передаёт JSON §B/§C только в сервис из конфигурации mock и проверяет его подтверждение. */
final readonly class HttpServiceCallbackGateway implements ServiceCallbackGateway
{
    public function __construct(private Factory $http, private string $baseUrl, private string $applicationId) {}

    /** Отправляет повторяемое уведомление без передачи операторского пароля. */
    public function notify(string $subscriberId, string $status, string $timeStamp): bool
    {
        return $this->send('/callbacks/subscription', ['applicationId' => $this->applicationId, 'subscriberId' => $subscriberId,
            'frequency' => 'Daily', 'status' => $status, 'version' => '1.0', 'timeStamp' => $timeStamp]);
    }

    /** Отправляет одно входящее SMS по адресу сервиса, возвращает признак подтверждения. */
    public function message(string $sourceAddress, string $message): bool
    {
        return $this->send('/callbacks/sms', ['applicationId' => $this->applicationId, 'sourceAddress' => $sourceAddress,
            'message' => $message, 'encoding' => '0', 'version' => '1.0']);
    }

    /** @param array<string,string> $fields */
    private function send(string $path, array $fields): bool
    {
        try {
            $response = $this->http->acceptJson()->asJson()->withoutRedirecting()->connectTimeout(2)->timeout(5)->post($this->baseUrl.$path, $fields);
        } catch (ConnectionException) {
            return false;
        }

        return $response->ok() && $response->json('statusCode') === 'S1000';
    }
}
