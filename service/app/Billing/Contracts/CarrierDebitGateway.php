<?php

declare(strict_types=1);

namespace App\Billing\Contracts;

use App\Billing\DTO\DebitRequestDTO;
use App\Billing\DTO\DebitResultDTO;

/** Выполняет одну отправку ранее разрешённого операторского дебета. */
interface CarrierDebitGateway
{
    /** Возвращает проверенный исход для переданного ключа без внутреннего повтора HTTP. */
    public function debit(DebitRequestDTO $request): DebitResultDTO;
}
