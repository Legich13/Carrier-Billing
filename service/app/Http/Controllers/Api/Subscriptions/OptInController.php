<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Subscriptions;

use App\Http\Requests\Api\Subscriptions\OptInRequest;
use App\Http\Resources\Subscriptions\SubscriberStatusResource;
use App\Subscriptions\Actions\OptInAction;
use Dedoc\Scramble\Attributes\Endpoint;
use Dedoc\Scramble\Attributes\Response;

/** Подключить Daily Pass через прикладной сценарий и вернуть явный публичный ответ. */
final class OptInController
{
    /** Передаёт валидированные поля в приложение и возвращает контракт сценария. */
    #[Endpoint(operationId: 'service.optIn', title: 'Подключить Daily Pass')]
    #[Response(status: 200, description: 'Подтверждённый результат', type: "array{subscriberId:string,status:'ACTIVE'|'INACTIVE'|'SUSPENDED'|'STOP_PENDING'}")]
    #[Response(status: 409, description: 'Другое операторское согласие', type: 'array{message:string}')]
    #[Response(status: 422, description: 'Ошибка полей JSON', type: 'array{message:string,errors:array<string,list<string>>}')]
    #[Response(status: 503, description: 'Ответ оператора не подтверждён', type: 'array{message:string}')]
    public function __invoke(OptInRequest $request, OptInAction $action): SubscriberStatusResource
    {
        return new SubscriberStatusResource($action->execute($request->string('msisdn')->toString()));
    }
}
