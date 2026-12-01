<?php

declare(strict_types=1);

namespace App\Http\Resources\Messaging;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** Сериализует только поля публичного ответа оператора для операции Принять MT SMS. */
final class SendSmsResource extends JsonResource
{
    public static $wrap;

    /** Возвращает поля протокола верхнего уровня без служебной обёртки.
     * @return array{statusCode:string,statusDetail:string}
     */
    public function toArray(Request $request): array
    {
        return ['statusCode' => 'S1000', 'statusDetail' => 'Success'];
    }
}
