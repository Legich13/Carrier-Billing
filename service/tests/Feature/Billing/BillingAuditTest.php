<?php

declare(strict_types=1);

namespace Tests\Feature\Billing;

use App\Billing\Services\BillingAuditService;
use Illuminate\Support\Carbon;
use Tests\Support\DailyPassCase;

final class BillingAuditTest extends DailyPassCase
{
    public function test_сверка_сохраняет_историю_каждой_попытки_и_ссылку(): void
    {
        $this->responses = ['E1318', 'S1000'];
        $this->optIn();
        $this->tick();
        Carbon::setTestNow(now()->addMinute());
        $this->tick();
        $service = app(BillingAuditService::class);
        $report = $service->find(self::PHONE, '2026-12-01');
        self::assertSame('succeeded', $report->status);
        self::assertSame('operator-receipt', $report->referenceId);
        self::assertCount(2, $report->attempts);
        self::assertSame('E1318', $report->attempts[0]->statusCode);
        self::assertSame('S1000', $report->attempts[1]->statusCode);
    }
}
