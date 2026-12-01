<?php

declare(strict_types=1);

namespace App\Http\Resources\Subscriptions;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** Выводит точное подтверждение операторского callback по приложению к заданию. */
final class CallbackAckResource extends JsonResource
{
    public static $wrap;

    /** Возвращает два обязательных поля операторского подтверждения.
     * @return array{statusCode:'S1000',statusDetail:'Success'}
     */
    public function toArray(Request $request): array
    {
        return ['statusCode' => 'S1000', 'statusDetail' => 'Success'];
    }
}
