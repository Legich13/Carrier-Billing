<?php

declare(strict_types=1);

namespace App\Http\Requests\Api;

use Illuminate\Container\Attributes\Config;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

/** Принимает только JSON оператора и сравнивает присланные реквизиты с локальной конфигурацией. */
abstract class CarrierRequest extends FormRequest
{
    /** Идентификаторы хранятся дословно. Управляющие символы не допускаются в идентичности оператора. */
    protected const string ADDRESS = 'required|string|max:255|not_regex:/\p{Cc}/u';

    /** Проверяет только предоставленное JSON-тело протокола, исключая query string.
     * @return array<array-key, mixed>
     */
    public function validationData(): array
    {
        return $this->isJson() ? $this->json()->all() : [];
    }

    /** Поля протокола и реквизиты чувствительны к регистру и пробелам, включая непрозрачный псевдоним. */
    protected function prepareForValidation(): void
    {
        $raw = $this->isJson() ? json_decode($this->getContent(), true) : null;
        $this->replace(is_array($raw) ? $raw : []);
    }

    /** Проверяет оба секрета до валидации запроса и до записи в PostgreSQL. */
    public function authorize(#[Config('carrier.application_id')] string $applicationId, #[Config('carrier.password')] string $password): bool
    {
        $providedId = $this->json('applicationId');
        $providedPassword = $this->json('password');

        return $applicationId !== '' && $password !== '' && is_string($providedId) && is_string($providedPassword)
            && hash_equals($applicationId, $providedId) && hash_equals($password, $providedPassword);
    }

    protected function failedAuthorization(): never
    {
        throw new HttpResponseException(response()->json(['statusCode' => 'E_AUTH', 'statusDetail' => 'Forbidden'], 403));
    }

    protected function failedValidation(Validator $validator): never
    {
        throw new HttpResponseException(response()->json(['statusCode' => 'E_INPUT', 'statusDetail' => 'Invalid request'], 422));
    }

    /** Правила конверта применяются ко всем внешним запросам.
     * @return array<string,string>
     */
    protected function credentials(): array
    {
        return ['applicationId' => 'required|string', 'password' => 'required|string'];
    }
}
