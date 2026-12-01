<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Billing;

use App\Billing\Actions\RecordDebitAction;
use App\Http\Requests\Api\Billing\DirectDebitRequest;
use App\Http\Resources\Billing\DirectDebitResource;
use Dedoc\Scramble\Attributes\Endpoint;
use Dedoc\Scramble\Attributes\Response;

/** Оплачивает запрос и возвращает исход после фиксации операторского журнала. */
final class DirectDebitController
{
    /** Публикует исход вызова оператора в формате приложения к заданию. */
    #[Endpoint(operationId: 'platform-mock.debit', title: 'Исполнить Direct Debit')]
    #[Response(status: 200, description: 'Исход обработки у оператора', type: 'array{statusCode:string,statusDetail:string,externalTrxId:string,internalTrxId:string,timeStamp:string,referenceId?:string}')]
    #[Response(status: 403, description: 'Неверные реквизиты', type: 'array{statusCode:string,statusDetail:string}')]
    #[Response(status: 422, description: 'Неверные параметры', type: 'array{statusCode:string,statusDetail:string}')]
    public function __invoke(DirectDebitRequest $request, RecordDebitAction $action): DirectDebitResource
    {
        return new DirectDebitResource($action->execute($request->toDTO()));
    }
}
