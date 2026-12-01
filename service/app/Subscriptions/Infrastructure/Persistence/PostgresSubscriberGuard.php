<?php

declare(strict_types=1);

namespace App\Subscriptions\Infrastructure\Persistence;

use App\Subscriptions\Contracts\SubscriberGuard;
use Closure;
use Illuminate\Support\Facades\DB;

/** Использует session lock PostgreSQL, освобождаемый также при гибели соединения. */
final class PostgresSubscriberGuard implements SubscriberGuard
{
    /** Коммиты журнала не снимают блокировку идентичности до завершения внешнего вызова.
     * @template T
     *
     * @param  Closure(): T  $work
     * @return T
     */
    public function run(int $subscriberId, Closure $work): mixed
    {
        $db = DB::connection();
        $db->select('select pg_advisory_lock(cast(? as bigint))', [$subscriberId]);
        try {
            return $work();
        } finally {
            $db->select('select pg_advisory_unlock(cast(? as bigint))', [$subscriberId]);
        }
    }
}
