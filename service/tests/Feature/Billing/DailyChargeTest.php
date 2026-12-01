<?php

declare(strict_types=1);

namespace Tests\Feature\Billing;

use App\Billing\Services\BillingAuditService;
use Illuminate\Support\Carbon;
use Tests\Support\DailyPassCase;

final class DailyChargeTest extends DailyPassCase
{
    public function test_два_запуска_в_один_день_создают_одно_списание_и_квитанцию(): void
    {
        $this->optIn();
        $this->tick();
        $this->tick();
        self::assertCount(1, $this->debits);
        self::assertSame('5.00', $this->debits[0]['amount']);
        self::assertSame('XTS', $this->debits[0]['currency']);
        self::assertSame('Mobile Account', $this->debits[0]['paymentInstrumentName']);
        self::assertCount(2, $this->messages);
        self::assertIsString($this->messages[1]['message']);
        self::assertStringContainsString('operator-receipt', $this->messages[1]['message']);
        Carbon::setTestNow('2026-12-02 00:00:01 UTC');
        $this->tick();
        self::assertCount(2, $this->debits);
        self::assertNotSame($this->debits[0]['externalTrxId'], $this->debits[1]['externalTrxId']);
    }

    public function test_два_одновременных_воркера_исполняют_оплату_один_раз(): void
    {
        $this->optIn();
        $this->interleave('/caas/direct/debit', fn () => $this->selectedCharge(), fn () => $this->selectedCharge());
        self::assertSame(['/caas/direct/debit', '/sms/send'], $this->wire());
    }

    public function test_два_абонента_получают_разные_суточные_ключи(): void
    {
        $this->optIn();
        $this->postJson('/subscriptions/opt-in', ['msisdn' => 'tel:19995550102'])->assertOk();
        $this->tick();
        self::assertCount(2, $this->debits);
        self::assertNotSame($this->debits[0]['externalTrxId'], $this->debits[1]['externalTrxId']);
    }

    public function test_смена_учётной_записи_не_повторяет_неопределённый_дебет_в_новой_области(): void
    {
        $this->responses = ['timeout'];
        $this->optIn();
        $this->tick();
        config(['carrier.mock.application_id' => 'other-demo-account']);
        Carbon::setTestNow(now()->addMinute());
        $this->selectedCharge();
        $this->tick();
        self::assertCount(1, $this->debits);
        $report = app(BillingAuditService::class)->find(self::PHONE, '2026-12-01');
        self::assertSame('reconciliation', $report->status);
        $this->postJson('/callbacks/subscription', ['applicationId' => 'other-demo-account', 'subscriberId' => self::PHONE, 'frequency' => 'daily', 'version' => '1.0', 'status' => 'REGISTERED', 'timeStamp' => '2026-12-01T09:02:00Z'])->assertConflict();
        $this->postJson('/subscriptions/opt-in', ['msisdn' => self::PHONE])->assertConflict();
        Carbon::setTestNow(now()->addDay());
        $this->tick();
        self::assertCount(1, $this->debits);
    }
}
