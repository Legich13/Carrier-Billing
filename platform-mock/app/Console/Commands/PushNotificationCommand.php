<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Subscriptions\Contracts\ServiceCallbackGateway;
use Illuminate\Console\Command;

/** Отправляет уведомление с заданным временем для демонстрации повторной доставки. */
final class PushNotificationCommand extends Command
{
    protected $signature = 'mock:notify {subscriberId} {status} {timeStamp}';

    protected $description = 'Доставить callback подписки в сервис';

    public function handle(ServiceCallbackGateway $gateway): int
    {
        $id = $this->argument('subscriberId');
        $status = $this->argument('status');
        $time = $this->argument('timeStamp');
        if ($id === '' || $time === ''
            || ! in_array($status, ['REGISTERED', 'UNREGISTERED', 'PENDING', 'CHARGE'], true)) {
            return self::INVALID;
        }

        return $gateway->notify($id, $status, $time) ? self::SUCCESS : self::FAILURE;
    }
}
