<?php

declare(strict_types=1);

namespace App\Messaging\Contracts;

use App\Messaging\DTO\SmsMessageDTO;

/** Передаёт сообщение MT без неявного повтора при таймауте. */
interface CarrierSmsGateway
{
    /** Подтверждает только явно принятый оператором MT. */
    public function send(SmsMessageDTO $sms): bool;
}
