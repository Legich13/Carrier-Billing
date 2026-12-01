<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Billing\Actions\DispatchDailyChargesAction;
use App\Messaging\Actions\DeliverSmsAction;
use Illuminate\Console\Command;

/** Ручной и периодический подбор разрешённых суточных платежей и отложенных MT. */
final class ChargeDailyPassCommand extends Command
{
    protected $signature = 'daily-pass:charge';

    protected $description = 'Подобрать суточные платежи и сообщения';

    public function handle(DispatchDailyChargesAction $charges, DeliverSmsAction $sms): int
    {
        $charges->execute();
        $sms->recover();

        return self::SUCCESS;
    }
}
