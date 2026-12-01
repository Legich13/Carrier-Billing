<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Subscriptions;

use App\Http\Requests\Api\Subscriptions\SubscriptionSendRequest;
use App\Http\Resources\Subscriptions\SubscriptionSendResource;
use App\Subscriptions\Actions\RecordSubscriptionAction;
use Dedoc\Scramble\Attributes\Endpoint;
use Dedoc\Scramble\Attributes\Response;

/** Передаёт запрос подключения или отключения и возвращает подтверждение по §A. */
final class SubscriptionSendController
{
    /** Публикует исход вызова оператора в формате приложения к заданию. */
    #[Endpoint(operationId: 'platform-mock.subscription.send', title: 'Изменить подписку у оператора')]
    #[Response(status: 200, description: 'Исход обработки у оператора', type: 'array{version:string,statusCode:string,statusDetail:string,requestId:string,subscriptionStatus:string}')]
    #[Response(status: 403, description: 'Неверные реквизиты', type: 'array{statusCode:string,statusDetail:string}')]
    #[Response(status: 422, description: 'Неверные параметры', type: 'array{statusCode:string,statusDetail:string}')]
    public function __invoke(SubscriptionSendRequest $request, RecordSubscriptionAction $action): SubscriptionSendResource
    {
        return new SubscriptionSendResource($action->execute($request->toDTO()));
    }
}
