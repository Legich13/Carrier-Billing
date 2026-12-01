<?php

declare(strict_types=1);

namespace App\Http\Requests\Api\Messaging;

use App\Subscriptions\Contracts\CarrierSubscriptionGateway;
use Illuminate\Foundation\Http\FormRequest;

/** Проверяет обязательные поля сценария до изменения состояния абонента. */
final class ReceiveSmsRequest extends FormRequest
{
    /** Использует только поля JSON-тела, чтобы query не изменял операцию.
     * @return array<string,mixed>
     */
    public function validationData(): array
    {
        return $this->isJson() ? array_filter($this->json()->all(), is_string(...), ARRAY_FILTER_USE_KEY) : [];
    }

    /** Принимает callback только для идентификатора выбранного приложения. */
    public function authorize(CarrierSubscriptionGateway $carrier): bool
    {
        $id = $this->isJson() ? $this->json('applicationId') : null;

        return is_string($id) && $carrier->accepts($id);
    }

    /** Определяет форму операторского идентификатора, сохраняя маскированные адреса.
     * @return array<string,list<string>>
     */
    public function rules(): array
    {
        return ['sourceAddress' => ['required', 'string', 'max:255', 'regex:/\A[^\p{C}]+\z/u'], 'encoding' => ['required', 'string', 'max:12'], 'message' => ['required', 'string', 'max:1024'], 'applicationId' => ['required', 'string', 'max:255'], 'version' => ['required', 'in:1.0']];
    }
}
