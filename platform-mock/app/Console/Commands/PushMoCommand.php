<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Subscriptions\Contracts\ServiceCallbackGateway;
use Illuminate\Console\Command;

/** Доставляет в сервис входящее сообщение оператора. */
final class PushMoCommand extends Command
{
    protected $signature = 'mock:mo {sourceAddress} {message}';

    protected $description = 'Доставить входящее MO в сервис';

    public function handle(ServiceCallbackGateway $gateway): int
    {
        $address = $this->argument('sourceAddress');
        $message = $this->argument('message');
        if ($address === '' || $message === '') {
            return self::INVALID;
        }

        return $gateway->message($address, $message) ? self::SUCCESS : self::FAILURE;
    }
}
