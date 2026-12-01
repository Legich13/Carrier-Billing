<?php

declare(strict_types=1);

namespace App\Http\Requests\Api\Messaging;

use App\Http\Requests\Api\CarrierRequest;
use App\Messaging\DTO\SendSmsDTO;

/** Проверяет конверт MT и явный список адресатов, допуская операторские псевдонимы. */
final class SendSmsRequest extends CarrierRequest
{
    /** Ограничивает размеры сообщения и адресатов до записи журнала.
     * @return array<string,string>
     */
    public function rules(): array
    {
        return [...$this->credentials(), 'version' => 'required|string|in:1.0', 'encoding' => 'required|string|in:0',
            'sourceAddress' => self::ADDRESS, 'message' => 'required|string|max:2000|not_regex:/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F-\x9F]/u',
            'destinationAddresses' => 'required|array|list|min:1|max:100', 'destinationAddresses.*' => self::ADDRESS.'|distinct:strict'];
    }

    /** Возвращает получателей MT и текст, не передавая реквизиты в хранилище. */
    public function toDTO(): SendSmsDTO
    {
        /** @var list<string> $addresses */
        $addresses = $this->validated('destinationAddresses');

        return new SendSmsDTO($addresses, (string) $this->string('message'));
    }
}
