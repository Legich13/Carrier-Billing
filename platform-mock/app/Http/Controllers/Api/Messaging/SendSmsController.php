<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Messaging;

use App\Http\Requests\Api\Messaging\SendSmsRequest;
use App\Http\Resources\Messaging\SendSmsResource;
use App\Messaging\Actions\RecordSmsAction;
use Dedoc\Scramble\Attributes\Endpoint;
use Dedoc\Scramble\Attributes\Response;

/** Передаёт адресатов и сообщение на запись MT и возвращает операторское подтверждение. */
final class SendSmsController
{
    /** Публикует исход вызова оператора в формате приложения к заданию. */
    #[Endpoint(operationId: 'platform-mock.sms.send', title: 'Принять MT SMS')]
    #[Response(status: 200, description: 'Исход обработки у оператора', type: 'array{statusCode:string,statusDetail:string}')]
    #[Response(status: 403, description: 'Неверные реквизиты', type: 'array{statusCode:string,statusDetail:string}')]
    #[Response(status: 422, description: 'Неверные параметры', type: 'array{statusCode:string,statusDetail:string}')]
    public function __invoke(SendSmsRequest $request, RecordSmsAction $action): SendSmsResource
    {
        $action->execute($request->toDTO());

        return new SendSmsResource(null);
    }
}
