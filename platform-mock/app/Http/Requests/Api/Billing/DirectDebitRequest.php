<?php

declare(strict_types=1);

namespace App\Http\Requests\Api\Billing;

use App\Billing\DTO\DirectDebitDTO;
use App\Http\Requests\Api\CarrierRequest;

/** Проверяет денежный контракт §D, включая строковую сумму с двумя знаками и валюту XTS. */
final class DirectDebitRequest extends CarrierRequest
{
    /** Не позволяет округлить дробь или превратить числовой JSON в платёжную строку.
     * @return array<string,string|list<string>>
     */
    public function rules(): array
    {
        return [...$this->credentials(), 'subscriberId' => self::ADDRESS, 'externalTrxId' => self::ADDRESS,
            'amount' => ['bail', 'required', 'string', 'regex:/\A(?!0+\.00\z)[0-9]{1,14}\.[0-9]{2}\z/D'],
            'paymentInstrumentName' => 'required|string|in:Mobile Account', 'currency' => 'required|string|in:XTS'];
    }

    /** Создаёт команду списания только из прошедших валидацию бизнес-полей. */
    public function toDTO(): DirectDebitDTO
    {
        return new DirectDebitDTO(
            hash('sha256', (string) $this->string('applicationId')),
            (string) $this->string('subscriberId'),
            (string) $this->string('externalTrxId'),
            (string) $this->string('amount'),
        );
    }
}
