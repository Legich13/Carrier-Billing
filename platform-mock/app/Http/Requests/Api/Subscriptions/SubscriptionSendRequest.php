<?php

declare(strict_types=1);

namespace App\Http\Requests\Api\Subscriptions;

use App\Http\Requests\Api\CarrierRequest;
use App\Subscriptions\DTO\SubscriptionSendDTO;

/** Принимает строки действия 1 и 0 для состояний регистрации одного непрозрачного идентификатора. */
final class SubscriptionSendRequest extends CarrierRequest
{
    /** Сверяет версию и действие по §A.
     * @return array<string,string>
     */
    public function rules(): array
    {
        return [...$this->credentials(), 'subscriberId' => self::ADDRESS, 'version' => 'required|string|in:1.0', 'action' => 'required|string|in:0,1'];
    }

    /** Передаёт действие и идентификатор без учётных данных адаптера. */
    public function toDTO(): SubscriptionSendDTO
    {
        return new SubscriptionSendDTO((string) $this->string('subscriberId'), (string) $this->string('action'));
    }
}
