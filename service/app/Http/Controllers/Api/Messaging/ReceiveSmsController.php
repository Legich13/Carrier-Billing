<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Messaging;

use App\Http\Requests\Api\Messaging\ReceiveSmsRequest;
use App\Http\Resources\Subscriptions\CallbackAckResource;
use App\Subscriptions\Actions\StopSubscriptionAction;
use Dedoc\Scramble\Attributes\Endpoint;
use Dedoc\Scramble\Attributes\Response;

/** Принять команду абонента через прикладной сценарий и вернуть явный публичный ответ. */
final class ReceiveSmsController
{
    /** Передаёт валидированные поля в приложение и возвращает контракт сценария. */
    #[Endpoint(operationId: 'service.receiveSms', title: 'Принять команду абонента')]
    #[Response(status: 200, description: 'Подтверждённый результат', type: "array{statusCode:'S1000',statusDetail:'Success'}")]
    #[Response(status: 403, description: 'Чужое приложение', type: 'array{message:string}')]
    #[Response(status: 409, description: 'Другое операторское согласие', type: 'array{message:string}')]
    #[Response(status: 422, description: 'Ошибка полей JSON', type: 'array{message:string,errors:array<string,list<string>>}')]
    #[Response(status: 503, description: 'Ответ оператора не подтверждён', type: 'array{message:string}')]
    public function __invoke(ReceiveSmsRequest $request, StopSubscriptionAction $action): CallbackAckResource
    {
        if (strtoupper(trim($request->string('message')->toString())) === 'STOP') {
            $action->execute($request->string('sourceAddress')->toString());
        }

        return new CallbackAckResource(null);
    }
}
