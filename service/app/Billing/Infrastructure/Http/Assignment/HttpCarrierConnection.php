<?php

declare(strict_types=1);

namespace App\Billing\Infrastructure\Http\Assignment;

use App\Billing\Contracts\CarrierConnection;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Factory;

/** HTTP-адаптер диагностики Daily Pass. Локальный оператор подтверждает готовность полем status. */
final readonly class HttpCarrierConnection implements CarrierConnection
{
    public function __construct(private Factory $http, private string $baseUrl) {}

    /** Отправляет явный запрос готовности и возвращает false при отказе хранилищ или транспорта. */
    public function probe(): bool
    {
        try {
            $response = $this->http->acceptJson()->withoutRedirecting()->timeout(5)->get($this->baseUrl.'/up');
        } catch (ConnectionException) {
            return false;
        }

        return $response->ok() && $response->json('status') === 'ok';
    }
}
