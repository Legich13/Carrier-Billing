<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Subscriptions;

use App\Http\Requests\Api\Subscriptions\ShowSubscriberStatusRequest;
use App\Http\Resources\Subscriptions\SubscriberStatusResource;
use App\Subscriptions\DTO\SubscriberStatusDTO;
use App\Subscriptions\Services\SubscriberStatusService;
use Dedoc\Scramble\Attributes\Endpoint;
use Dedoc\Scramble\Attributes\Response;

/** Проверить состояние подписки через прикладной сценарий и вернуть явный публичный ответ. */
final class ShowSubscriberStatusController
{
    /** Передаёт валидированные поля в приложение и возвращает контракт сценария. */
    #[Endpoint(operationId: 'service.subscriberStatus', title: 'Проверить состояние подписки')]
    #[Response(status: 200, description: 'Подтверждённый результат', type: "array{subscriberId:string,status:'ACTIVE'|'INACTIVE'|'SUSPENDED'|'STOP_PENDING'}")]
    #[Response(status: 404, description: 'Подписка отсутствует', type: 'array{message:string}')]
    #[Response(status: 409, description: 'Другое операторское согласие', type: 'array{message:string}')]
    #[Response(status: 422, description: 'Ошибка полей JSON', type: 'array{message:string,errors:array<string,list<string>>}')]
    public function __invoke(ShowSubscriberStatusRequest $request, SubscriberStatusService $action): SubscriberStatusResource
    {
        $subscriber = $action->find($request->string('subscriberId')->toString());
        abort_if(! $subscriber instanceof SubscriberStatusDTO, 404);

        return new SubscriberStatusResource($subscriber);
    }
}
