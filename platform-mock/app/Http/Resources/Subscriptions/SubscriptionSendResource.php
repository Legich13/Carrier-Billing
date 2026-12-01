<?php

declare(strict_types=1);

namespace App\Http\Resources\Subscriptions;

use App\Subscriptions\DTO\SubscriptionResultDTO;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** Сериализует только поля публичного ответа оператора для операции Изменить подписку у оператора. */
final class SubscriptionSendResource extends JsonResource
{
    public static $wrap;

    /** Возвращает поля протокола верхнего уровня без служебной обёртки.
     * @return array{version:string,statusCode:string,statusDetail:string,requestId:string,subscriptionStatus:string}
     */
    public function toArray(Request $request): array
    {
        $result = $this->resource;
        assert($result instanceof SubscriptionResultDTO);

        return ['version' => '1.0', 'requestId' => $result->requestId, 'statusCode' => 'S1000',
            'statusDetail' => 'SUCCESS', 'subscriptionStatus' => $result->subscriptionStatus];
    }
}
