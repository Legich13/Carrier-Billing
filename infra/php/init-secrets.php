<?php

declare(strict_types=1);

const CONFIG_ROOT = '/run/daily-pass';

function writeFileAtomically(string $path, string $value, int $mode, ?string $owner = null): void
{
    $temporary = $path.'.tmp';
    if (file_put_contents($temporary, $value) === false
        || ! chmod($temporary, $mode)
        || ($owner !== null && ! chown($temporary, $owner))
        || ! rename($temporary, $path)) {
        throw new RuntimeException('Failed to persist runtime configuration.');
    }
}

function storedSecret(string $file, int $mode = 0400): string
{
    $path = CONFIG_ROOT.'/postgres/'.$file;
    if (! is_file($path)) {
        writeFileAtomically($path, bin2hex(random_bytes(32)), $mode);
    }

    $value = file_get_contents($path);
    if ($value === false || $value === '') {
        throw new RuntimeException('Failed to load runtime configuration.');
    }

    return $value;
}

umask(0077);
storedSecret('password', 0444);
$carrierId = storedSecret('carrier-id');
$carrierPassword = storedSecret('carrier-password');

foreach (['service' => [0, 1], 'platform-mock' => [2, 3]] as $app => [$redisDb, $cacheDb]) {
    $path = CONFIG_ROOT.'/'.$app.'/application.env';
    if (is_file($path)) {
        continue;
    }

    $dbName = $app === 'service' ? 'daily_pass_service' : 'daily_pass_mock';
    $port = $app === 'service' ? 8080 : 8081;
    $dbPassword = bin2hex(random_bytes(32));
    $appKey = 'base64:'.base64_encode(random_bytes(32));
    $env = <<<ENV
    APP_NAME=$app
    APP_ENV=local
    APP_DEBUG=false
    APP_KEY=$appKey
    APP_URL=http://localhost:$port
    DB_CONNECTION=pgsql
    DB_HOST=postgres
    DB_PORT=5432
    DB_DATABASE=$dbName
    DB_USERNAME=$dbName
    DB_PASSWORD=$dbPassword
    REDIS_CLIENT=phpredis
    REDIS_HOST=redis
    REDIS_PORT=6379
    REDIS_DB=$redisDb
    REDIS_CACHE_DB=$cacheDb
    REDIS_PREFIX=$app:
    CACHE_PREFIX=$app:cache:
    CACHE_STORE=redis
    QUEUE_CONNECTION=redis
    REDIS_QUEUE=$app
    SESSION_DRIVER=array
    LOG_CHANNEL=stderr
    CARRIER_BASE_URL=http://gateway:8081
    SERVICE_BASE_URL=http://gateway:8080
    CARRIER_APPLICATION_ID=$carrierId
    CARRIER_PASSWORD=$carrierPassword
    ENV;
    writeFileAtomically($path, $env."\n", 0400, 'www-data');
}
