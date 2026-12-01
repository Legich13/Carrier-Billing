<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Dedoc\Scramble\Attributes\Endpoint;
use Dedoc\Scramble\Attributes\Response;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redis;
use Throwable;

/** Проверяет доступ приложения к истории миграций и Redis. */
final class HealthController
{
    /** Возвращает готовность приложения или HTTP 503 при отказе хранилища. */
    #[Endpoint(operationId: 'platform-mock.health', title: 'Проверить готовность приложения')]
    #[Response(status: 200, description: 'Хранилища готовы', type: "array{application: 'platform-mock', status: 'ok'}")]
    #[Response(status: 503, description: 'Хранилище недоступно', type: "array{application: 'platform-mock', status: 'unavailable'}")]
    public function __invoke(): JsonResponse
    {
        try {
            DB::table('migrations')->limit(1)->value('id');
            Redis::connection()->command('ping');
        } catch (Throwable) {
            return response()->json(['application' => 'platform-mock', 'status' => 'unavailable'], 503);
        }

        return response()->json(['application' => 'platform-mock', 'status' => 'ok']);
    }
}
