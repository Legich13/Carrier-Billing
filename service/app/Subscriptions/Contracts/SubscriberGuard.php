<?php

declare(strict_types=1);

namespace App\Subscriptions\Contracts;

use Closure;

/** Сериализует решение о доступе к оплате и локальный STOP между отдельными коммитами. */
interface SubscriberGuard
{
    /** Удерживает блокировку для адреса до завершения вызова.
     * @template T
     *
     * @param  Closure(): T  $work
     * @return T
     */
    public function run(int $subscriberId, Closure $work): mixed;
}
