<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Billing\Infrastructure\Persistence\EloquentDebitRepository;
use Illuminate\Console\Command;

/** Устанавливает подтверждённый код из перечня §E для следующего запроса на списание. */
final class ConfigureDebitCommand extends Command
{
    protected $signature = 'mock:debit-code {code}';

    protected $description = 'Установить сценарий Direct Debit';

    public function handle(EloquentDebitRepository $repository): int
    {
        $code = $this->argument('code');
        if (! in_array($code, ['S1000', 'E1326', 'E1308', 'E1318', 'E1337'], true)) {
            return self::INVALID;
        }
        $repository->configure($code);

        return self::SUCCESS;
    }
}
