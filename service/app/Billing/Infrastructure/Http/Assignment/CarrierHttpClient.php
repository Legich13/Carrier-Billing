<?php

declare(strict_types=1);

namespace App\Billing\Infrastructure\Http\Assignment;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Factory;

/** Передаёт реквизиты только выбранному адресу и ограничивает время ожидания оператора. */
final readonly class CarrierHttpClient
{
    public function __construct(private Factory $http, private string $baseUrl, private string $applicationId, private string $password) {}

    /** Сопоставляет идентификатор входящего сообщения без вывода значений в лог. */
    public function accepts(string $id): bool
    {
        return hash_equals($this->applicationId, $id);
    }

    /** Отправляет JSON без перенаправления; возвращает null при неопределённом транспортном исходе.
     * @param  array<string,mixed>  $body
     * @return array<string,mixed>|null
     */
    public function post(string $path, array $body): ?array
    {
        try {
            $response = $this->http->acceptJson()->asJson()->withoutRedirecting()->connectTimeout(2)->timeout(5)
                ->post($this->baseUrl.$path, $body + ['applicationId' => $this->applicationId, 'password' => $this->password]);
        } catch (ConnectionException) {
            return null;
        }
        if (! $response->successful()) {
            return null;
        }
        $payload = $response->json();
        if (! is_array($payload)) {
            return [];
        }

        return array_filter($payload, is_string(...), ARRAY_FILTER_USE_KEY);
    }
}
