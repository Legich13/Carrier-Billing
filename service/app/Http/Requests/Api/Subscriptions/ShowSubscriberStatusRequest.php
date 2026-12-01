<?php

declare(strict_types=1);

namespace App\Http\Requests\Api\Subscriptions;

use Illuminate\Foundation\Http\FormRequest;

/** Проверяет обязательные поля сценария до изменения состояния абонента. */
final class ShowSubscriberStatusRequest extends FormRequest
{
    /** Использует только поля JSON-тела, чтобы query не изменял операцию.
     * @return array<string,mixed>
     */
    public function validationData(): array
    {
        return $this->isJson() ? array_filter($this->json()->all(), is_string(...), ARRAY_FILTER_USE_KEY) : [];
    }

    /** Определяет форму операторского идентификатора, сохраняя маскированные адреса.
     * @return array<string,list<string>>
     */
    public function rules(): array
    {
        return ['subscriberId' => ['required', 'string', 'max:255', 'regex:/\A[^\p{C}]+\z/u']];
    }
}
