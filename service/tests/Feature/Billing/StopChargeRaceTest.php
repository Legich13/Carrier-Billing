<?php

declare(strict_types=1);

namespace Tests\Feature\Billing;

use App\Billing\Services\BillingAuditService;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\Support\DailyPassCase;

final class StopChargeRaceTest extends DailyPassCase
{
    public function test_отключение_до_исполнения_ранее_поставленной_задачи_отзывает_допуск(): void
    {
        $this->optIn();
        $this->stop();
        $this->stop();
        $this->tick();
        self::assertSame([], $this->debits);
        self::assertSame(['1', '0'], $this->actions);
        self::assertCount(2, $this->messages);
        $this->postJson('/subscriptions/status', ['subscriberId' => self::PHONE])->assertOk()->assertJsonPath('status', 'INACTIVE');
    }

    public function test_отключение_после_списания_останавливает_повторы_и_новые_дни(): void
    {
        $this->optIn();
        $this->tick();
        $this->stop();
        Carbon::setTestNow(now()->addDay());
        $this->tick();
        self::assertCount(1, $this->debits);
        self::assertCount(3, $this->messages);
    }

    public function test_удерживаемый_оператором_дебет_предшествует_подтверждению_stop(): void
    {
        $this->optIn();
        $this->interleave('/caas/direct/debit', fn () => $this->selectedCharge(), fn () => $this->stop(), function (bool $secondIsBlocked): void {
            self::assertTrue($secondIsBlocked, 'STOP ждёт PostgreSQL-блокировку процесса дебета, пока ответ оператора удерживается');
            self::assertFileDoesNotExist($this->probeDir.'/second-done', 'Подтверждение STOP ещё не возвращено');
            self::assertNotContains('/subscription/send.0', $this->wire());
        });
        $this->selectedCharge();
        self::assertSame(1, array_count_values($this->wire())['/caas/direct/debit']);
        $this->postJson('/subscriptions/status', ['subscriberId' => self::PHONE])->assertOk()->assertJsonPath('status', 'INACTIVE');
    }

    public function test_захваченное_задание_проверяет_допуск_пока_оператор_подтверждает_stop(): void
    {
        $this->optIn();
        $this->interleave('/subscription/send.0', fn () => $this->stop(), fn () => $this->selectedCharge());
        self::assertNotContains('/caas/direct/debit', $this->wire());
        $this->postJson('/subscriptions/status', ['subscriberId' => self::PHONE])->assertOk()->assertJsonPath('status', 'INACTIVE');
    }

    public function test_принятый_sto_p_блокирует_дебет_до_подтверждения_отключения(): void
    {
        $this->optIn();
        $this->subscriptionReply = 'timeout';
        $this->postJson('/callbacks/sms', ['applicationId' => 'test-application', 'sourceAddress' => self::PHONE, 'message' => 'STOP', 'encoding' => '0', 'version' => '1.0'])->assertServiceUnavailable();
        $this->postJson('/subscriptions/status', ['subscriberId' => self::PHONE])->assertOk()->assertJsonPath('status', 'STOP_PENDING');
        $this->selectedCharge();
        self::assertCount(0, $this->debits);
        self::assertCount(1, $this->messages);
        $this->notify(self::PHONE, 'UNREGISTERED', '2026-12-01T09:00:03Z');
        $this->postJson('/subscriptions/status', ['subscriberId' => self::PHONE])->assertOk()->assertJsonPath('status', 'INACTIVE');
        self::assertCount(2, $this->messages);
    }

    public function test_новое_согласие_не_стирает_неопределённый_исход_прошлой_подписки(): void
    {
        $this->responses = ['timeout'];
        $this->optIn();
        $this->tick();
        $this->stop();
        $this->optIn();
        Carbon::setTestNow(now()->addMinute());
        $this->tick();
        $report = app(BillingAuditService::class)->find(self::PHONE, '2026-12-01');
        self::assertSame('reconciliation', $report->status);
        self::assertCount(1, $this->debits);
    }

    #[DataProvider('stopConfirmation')]
    public function test_новый_стоп_отменяет_неподтвержденное_повторное_подключение(bool $loseStopReply): void
    {
        $this->optIn();
        $this->stop();
        Carbon::setTestNow(now()->addMinute());
        $this->subscriptionReply = 'timeout';
        $this->postJson('/subscriptions/opt-in', ['msisdn' => self::PHONE])->assertServiceUnavailable();
        $this->subscriptionReply = $loseStopReply ? 'timeout' : null;
        $mo = ['applicationId' => 'test-application', 'sourceAddress' => self::PHONE, 'message' => 'STOP', 'version' => '1.0', 'encoding' => '0'];
        $this->postJson('/callbacks/sms', $mo)->assertStatus($loseStopReply ? 503 : 200);
        self::assertSame(['1', '0', '1', '0'], $this->actions);
        $this->notify(self::PHONE, 'REGISTERED', now()->addSeconds(1)->toIso8601String());
        $this->postJson('/subscriptions/status', ['subscriberId' => self::PHONE])->assertJsonPath('status', $loseStopReply ? 'STOP_PENDING' : 'INACTIVE');
        $this->tick();
        self::assertSame([], $this->debits);
        self::assertCount($loseStopReply ? 2 : 3, $this->messages);
        $this->notify(self::PHONE, 'UNREGISTERED', now()->addSeconds(2)->toIso8601String());
        $this->notify(self::PHONE, 'UNREGISTERED', now()->addSeconds(2)->toIso8601String());
        $this->subscriptionReply = null;
        $this->stop();
        self::assertSame(['1', '0', '1', '0'], $this->actions);
        self::assertCount(3, $this->messages);
        $this->postJson('/subscriptions/status', ['subscriberId' => self::PHONE])->assertJsonPath('status', 'INACTIVE');
        $this->tick();
        self::assertSame([], $this->debits);
    }

    /** @return list<array{bool}> */
    public static function stopConfirmation(): array
    {
        return [[false], [true]];
    }

    public function test_более_ранний_отзыв_не_подтверждает_ожидающий_стоп(): void
    {
        $this->optIn();
        Carbon::setTestNow('2026-12-01T09:01:00.400000Z');
        $this->subscriptionReply = 'timeout';
        $mo = ['applicationId' => 'test-application', 'sourceAddress' => self::PHONE, 'message' => 'STOP', 'version' => '1.0', 'encoding' => '0'];
        $this->postJson('/callbacks/sms', $mo)->assertServiceUnavailable();
        $this->notify(self::PHONE, 'UNREGISTERED', '2026-12-01T09:01:00.110Z');
        $this->postJson('/subscriptions/status', ['subscriberId' => self::PHONE])->assertJsonPath('status', 'STOP_PENDING');
        $this->selectedCharge();
        self::assertSame([], $this->debits);
        self::assertCount(1, $this->messages);
        $this->notify(self::PHONE, 'UNREGISTERED', '2026-12-01T09:01:00.500Z');
        $this->postJson('/subscriptions/status', ['subscriberId' => self::PHONE])->assertJsonPath('status', 'INACTIVE');
        self::assertCount(2, $this->messages);
    }

    public function test_отмена_ожидающего_согласия_из_прежней_версии_создаёт_собственное_прощание(): void
    {
        $this->optIn();
        $this->stop();
        // В прежней схеме переходов версия увеличивалась при подтверждении, а ожидание сохраняло прежнюю версию.
        DB::table('subscribers')->where('address', self::PHONE)
            ->update(['opt_in_pending' => true, 'opt_in_started_at' => now('UTC')]);
        $this->stop();
        $this->stop();
        self::assertCount(3, $this->messages);
        self::assertSame(['1', '0', '0'], $this->actions);
        $this->notify(self::PHONE, 'REGISTERED', now()->addSeconds(1)->toIso8601String());
        $this->tick();
        self::assertSame([], $this->debits);
    }
}
