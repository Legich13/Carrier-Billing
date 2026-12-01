<?php

declare(strict_types=1);

namespace App\Billing\Contracts;

/**
 * Граница диагностики подключения со стороны биллинга. Формат ответа определяет адаптер оператора.
 */
interface CarrierConnection
{
    /** Проверяет доступность оператора без подписки, списания или отправки SMS. */
    public function probe(): bool;
}
