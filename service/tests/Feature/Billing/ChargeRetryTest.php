<?php

declare(strict_types=1);

namespace Tests\Feature\Billing;

use App\Billing\Services\BillingAuditService;
use App\Jobs\Billing\ChargeSubscriberForDay;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Queue;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\Support\DailyPassCase;

final class ChargeRetryTest extends DailyPassCase
{
    #[DataProvider('backoffs')]
    public function test_льготный_повтор_ограничен_и_сохраняет_ключ(string $code, int $delay, int $second): void
    {
        $this->responses = [$code, $code, $code];
        $this->optIn();
        $this->tick();
        Carbon::setTestNow(now()->addMinutes($delay)->subSecond());
        $this->tick();
        self::assertCount(1, $this->debits);
        Carbon::setTestNow(now()->addSecond());
        $this->tick();
        self::assertCount(2, $this->debits);
        Carbon::setTestNow(now()->addMinutes($second));
        $this->tick();
        Carbon::setTestNow(now()->addHour());
        $this->tick();
        self::assertCount(3, $this->debits);
        self::assertCount(1, array_unique(array_filter(array_column($this->debits, 'externalTrxId'), is_string(...))));
        self::assertCount(1, $this->messages);
    }

    /** @return list<array{string,int,int}> */
    public static function backoffs(): array
    {
        return [['E1326', 30, 120], ['E1318', 1, 5]];
    }

    public function test_повтор_доступен_в_последнюю_секунду_расчетного_дня(): void
    {
        Carbon::setTestNow('2026-12-01 23:29:59 UTC');
        $this->responses = ['E1326', 'S1000'];
        $this->optIn();
        $this->tick();
        $audit = app(BillingAuditService::class);
        self::assertSame('retry', $audit->find(self::PHONE, '2026-12-01')->status);

        Carbon::setTestNow('2026-12-01 23:59:58 UTC');
        $this->tick();
        self::assertCount(1, $this->debits);
        Carbon::setTestNow('2026-12-01 23:59:59 UTC');
        $this->tick();
        self::assertCount(2, $this->debits);
        self::assertSame($this->debits[0], $this->debits[1]);
        self::assertSame('succeeded', $audit->find(self::PHONE, '2026-12-01')->status);
        self::assertCount(2, $this->messages);
    }

    #[DataProvider('midnightBackoffs')]
    public function test_повтор_ровно_в_полночь_закрывается_при_первом_отказе(string $time, string $code): void
    {
        Carbon::setTestNow('2026-12-01 '.$time.' UTC');
        $this->responses = [$code];
        $this->optIn();
        $this->tick();
        $report = app(BillingAuditService::class)->find(self::PHONE, '2026-12-01');
        self::assertSame('expired', $report->status);
        self::assertCount(1, $report->attempts);
        self::assertSame($code, $report->attempts[0]->statusCode);
        self::assertCount(1, $this->messages);
    }

    /** @return array<string,array{string,string}> */
    public static function midnightBackoffs(): array
    {
        return [
            '30 минут до полуночи' => ['23:30:00', 'E1326'],
            'минута до полуночи' => ['23:59:00', 'E1318'],
        ];
    }

    public function test_вчерашнее_задание_из_очереди_пропускается_а_новый_день_получает_свой_ключ(): void
    {
        Carbon::setTestNow('2026-12-01 23:29:59 UTC');
        $this->responses = ['E1326', 'S1000'];
        $this->optIn();
        $this->tick();
        Carbon::setTestNow('2026-12-01 23:59:59 UTC');
        Queue::fakeFor(function (): void {
            $this->tick();
            $job = Queue::pushed(ChargeSubscriberForDay::class)->sole();
            self::assertInstanceOf(ChargeSubscriberForDay::class, $job);

            Carbon::setTestNow('2026-12-02 00:00:00 UTC');
            app()->call([$job, 'handle']);
        });

        self::assertCount(1, $this->debits);
        $audit = app(BillingAuditService::class);
        $yesterday = $audit->find(self::PHONE, '2026-12-01');
        self::assertSame('expired', $yesterday->status);
        self::assertCount(1, $yesterday->attempts);
        $this->tick();
        self::assertCount(2, $this->debits);
        $today = $audit->find(self::PHONE, '2026-12-02');
        self::assertSame('succeeded', $today->status);
        self::assertCount(1, $today->attempts);
        self::assertSame($yesterday->externalTrxId, $this->debits[0]['externalTrxId']);
        self::assertSame($today->externalTrxId, $this->debits[1]['externalTrxId']);
        self::assertNotSame($yesterday->externalTrxId, $today->externalTrxId);
        self::assertCount(2, $this->messages);
    }

    #[DataProvider('terminal')]
    public function test_неподтвержденный_ответ_не_создает_квитанцию(string $code, string $state): void
    {
        $this->responses = [$code];
        $this->optIn();
        $this->tick();
        Carbon::setTestNow(now()->addHours(3));
        $this->tick();
        self::assertCount(1, $this->debits);
        self::assertCount(1, $this->messages);
        $this->postJson('/subscriptions/status', ['subscriberId' => self::PHONE])->assertOk()->assertJsonPath('status', $state);
    }

    /** @return list<array{string,string}> */
    public static function terminal(): array
    {
        return [['E1308', 'SUSPENDED'], ['E1337', 'ACTIVE'], ['wrong-key', 'ACTIVE'], ['empty-ref', 'ACTIVE']];
    }

    public function test_повтор_сохраняет_исходные_поля_после_смены_тарифа(): void
    {
        $this->responses = ['E1318', 'S1000'];
        $this->optIn();
        $this->tick();
        config(['carrier.daily_amount' => '8.99']);
        Carbon::setTestNow(now()->addMinutes(2));
        $this->tick();
        self::assertSame($this->debits[0], $this->debits[1]);
    }

    public function test_неизвестный_дебет_повторяется_однократно_с_прежним_ключом_до_сверки(): void
    {
        $this->responses = ['timeout', 'timeout'];
        $this->optIn();
        $this->tick();
        $this->tick();
        self::assertCount(1, $this->debits);
        Carbon::setTestNow(now()->addSeconds(31));
        $this->tick();
        Carbon::setTestNow(now()->addMinutes(3));
        $this->tick();
        self::assertCount(2, $this->debits);
        self::assertSame($this->debits[0], $this->debits[1]);
        self::assertCount(1, $this->messages);
    }
}
