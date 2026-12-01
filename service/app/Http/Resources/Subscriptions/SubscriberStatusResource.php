<?php

declare(strict_types=1);

namespace App\Http\Resources\Subscriptions;

use App\Subscriptions\DTO\SubscriberStatusDTO;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** Открывает читателю только запрошенный адрес и текущее состояние подписки. */
final class SubscriberStatusResource extends JsonResource
{
    public static $wrap;

    public function __construct(private readonly SubscriberStatusDTO $subscriber)
    {
        parent::__construct($subscriber);
    }

    /** Возвращает данные подписки без ключей профиля и внутренних идентификаторов.
     * @return array{subscriberId:string,status:string}
     */
    public function toArray(Request $request): array
    {
        return ['subscriberId' => $this->subscriber->address, 'status' => $this->subscriber->status];
    }
}
