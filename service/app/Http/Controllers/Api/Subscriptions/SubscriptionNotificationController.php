<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Subscriptions;

use App\Http\Requests\Api\Subscriptions\SubscriptionNotificationRequest;
use App\Http\Resources\Subscriptions\CallbackAckResource;
use App\Subscriptions\Actions\ApplyNotificationAction;
use App\Subscriptions\DTO\SubscriptionNotificationDTO;
use Dedoc\Scramble\Attributes\Endpoint;
use Dedoc\Scramble\Attributes\Response;

/** Принять уведомление подписки через прикладной сценарий и вернуть явный публичный ответ. */
final class SubscriptionNotificationController
{
    /** Передаёт валидированные поля в приложение и возвращает контракт сценария. */
    #[Endpoint(operationId: 'service.subscriptionNotification', title: 'Принять уведомление подписки')]
    #[Response(status: 200, description: 'Подтверждённый результат', type: "array{statusCode:'S1000',statusDetail:'Success'}")]
    #[Response(status: 403, description: 'Чужое приложение', type: 'array{message:string}')]
    #[Response(status: 409, description: 'Другое операторское согласие', type: 'array{message:string}')]
    #[Response(status: 422, description: 'Ошибка полей JSON', type: 'array{message:string,errors:array<string,list<string>>}')]
    public function __invoke(SubscriptionNotificationRequest $request, ApplyNotificationAction $action): CallbackAckResource
    {
        $action->execute(new SubscriptionNotificationDTO($request->string('subscriberId')->toString(), $request->string('status')->toString(),
            $request->string('timeStamp')->toString(), $request->string('frequency')->toString(), $request->string('version')->toString()));

        return new CallbackAckResource(null);
    }
}
