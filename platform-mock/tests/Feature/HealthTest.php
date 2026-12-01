<?php

declare(strict_types=1);

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Redis;

uses(RefreshDatabase::class);

test('показывает готовность приложения и хранилищ', function (): void {
    $this->getJson('/up')
        ->assertOk()
        ->assertExactJson(['application' => 'platform-mock', 'status' => 'ok']);
});

test('возвращает недоступность при отказе Redis', function (): void {
    Redis::shouldReceive('connection')->once()->andThrow(new RuntimeException('Хранилище недоступно'));

    $this->getJson('/up')
        ->assertServiceUnavailable()
        ->assertExactJson(['application' => 'platform-mock', 'status' => 'unavailable']);
});

test('публикует контракт готовности и открывает Scalar', function (): void {
    $this->getJson('/api/docs/openapi.json')
        ->assertOk()
        ->assertJsonPath('paths./up.get.operationId', 'platform-mock.health')
        ->assertJsonPath('paths./up.get.responses.200.content.application/json.schema.type', 'object')
        ->assertJsonPath('paths./up.get.responses.503.content.application/json.schema.type', 'object');

    $this->get('/scalar')->assertOk();
});
