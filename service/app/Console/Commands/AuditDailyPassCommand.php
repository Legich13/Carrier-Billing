<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Billing\Services\BillingAuditService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;

/** Читает идентификатор и день из stdin, чтобы адрес отсутствовал в командной строке. */
final class AuditDailyPassCommand extends Command
{
    protected $signature = 'daily-pass:audit';

    protected $description = 'Прочитать историю платежа по JSON из stdin';

    public function handle(BillingAuditService $audit): int
    {
        $line = stream_get_contents(STDIN, 4097);
        $data = is_string($line) && strlen($line) <= 4096 ? json_decode($line, true) : null;
        if (! is_array($data) || Validator::make($data, ['subscriberId' => ['required', 'string', 'max:255', 'regex:/\A[^\p{C}]+\z/u'], 'billingDay' => ['required', 'date_format:Y-m-d']])->fails() || ! is_string($data['subscriberId']) || ! is_string($data['billingDay'])) {
            $this->error('Нужны корректные subscriberId и billingDay.');

            return self::INVALID;
        }
        $this->line(json_encode($audit->find($data['subscriberId'], $data['billingDay']), JSON_THROW_ON_ERROR));

        return self::SUCCESS;
    }
}
