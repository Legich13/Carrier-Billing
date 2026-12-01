<?php

declare(strict_types=1);

namespace App\Http\Resources\Billing;

use App\Billing\DTO\DirectDebitResultDTO;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** Сериализует только поля публичного ответа оператора для операции Исполнить Direct Debit. */
final class DirectDebitResource extends JsonResource
{
    public static $wrap;

    /** Возвращает поля протокола верхнего уровня без служебной обёртки.
     * @return array{statusCode:string,statusDetail:string,externalTrxId:string,internalTrxId:string,timeStamp:string,referenceId?:string}
     */
    public function toArray(Request $request): array
    {
        $result = $this->resource;
        assert($result instanceof DirectDebitResultDTO);
        $detail = match ($result->statusCode) {
            'S1000' => 'Request was successfully processed',
            'E1337' => 'Duplicate request',
            'E1326' => 'Insufficient balance',
            'E1318' => 'Transaction limit exceeded',
            'E1308' => 'Permanent charging error',
            default => 'Processing error',
        };
        $response = ['statusCode' => $result->statusCode, 'statusDetail' => $detail, 'externalTrxId' => $result->externalTrxId,
            'internalTrxId' => $result->internalTrxId, 'timeStamp' => $result->timeStamp];
        if ($result->referenceId !== null) {
            $response['referenceId'] = $result->referenceId;
        }

        return $response;
    }
}
