<?php

declare(strict_types=1);

namespace Tests\Feature\Subscriptions;

use App\Billing\Services\BillingAuditService;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\Support\DailyPassCase;

final class SubscriptionNotificationTest extends DailyPassCase
{
    public function test_повтор_и_задержавшееся_уведомление_не_возобновляют_старую_подписку(): void
    {
        $alias = 'opaque-customer-A';
        $this->notify($alias, 'REGISTERED', '2026-12-01T08:00:00Z');
        $this->notify($alias, 'REGISTERED', '2026-12-01T08:00:00Z');
        $this->postJson('/subscriptions/status', ['subscriberId' => $alias])->assertOk()->assertJsonPath('status', 'ACTIVE');
        $this->notify($alias, 'UNREGISTERED', '2026-12-01T08:02:00Z');
        $this->notify($alias, 'REGISTERED', '2026-12-01T08:01:00Z');
        $this->postJson('/subscriptions/status', ['subscriberId' => $alias])->assertOk()->assertJsonPath('status', 'INACTIVE');
        self::assertSame([], $this->debits);
    }

    public function test_чужой_application_id_отклоняется_без_изменения_состояния(): void
    {
        $this->postJson('/callbacks/subscription', ['applicationId' => 'wrong', 'subscriberId' => 'opaque-customer-A',
            'frequency' => 'daily', 'status' => 'REGISTERED', 'timeStamp' => '2026-12-01T08:00:00Z', 'version' => '1.0'])->assertForbidden();
    }

    public function test_подтверждение_потерянного_ответа_подключения_и_sto_p_не_дублирует_sms(): void
    {
        $this->subscriptionReply = 'timeout';
        $this->postJson('/subscriptions/opt-in', ['msisdn' => self::PHONE])->assertServiceUnavailable();
        $this->subscriptionReply = null;
        $this->notify(self::PHONE, 'REGISTERED', '2026-12-01T09:00:01Z');
        $this->notify(self::PHONE, 'REGISTERED', '2026-12-01T09:00:01Z');
        self::assertCount(1, $this->messages);
        $this->subscriptionReply = 'timeout';
        $this->postJson('/callbacks/sms', ['applicationId' => 'test-application', 'sourceAddress' => self::PHONE, 'message' => 'STOP', 'encoding' => '0', 'version' => '1.0'])->assertServiceUnavailable();
        $this->subscriptionReply = null;
        $this->notify(self::PHONE, 'UNREGISTERED', '2026-12-01T09:00:02Z');
        $this->notify(self::PHONE, 'UNREGISTERED', '2026-12-01T09:00:02Z');
        self::assertCount(2, $this->messages);
        $this->stop();
        self::assertSame(['1', '0'], $this->actions);
    }

    public function test_маскированный_адрес_оператора_с_tel_сохраняется_непрозрачно(): void
    {
        $address = ' tel:masked-AbC 42 ';
        $this->notify($address, 'REGISTERED', '2026-12-01T09:01:00Z');
        $this->postJson('/subscriptions/status', ['subscriberId' => $address])->assertOk()->assertJsonPath('subscriberId', $address);
        $this->tick();
        self::assertSame($address, $this->debits[0]['subscriberId']);
        self::assertSame('succeeded', app(BillingAuditService::class)->find($address, '2026-12-01')->status);
    }

    #[DataProvider('overlappingWithdrawals')]
    public function test_отзыв_в_интервале_регистрации_исключает_дебет(string $start, string $reply, string $event): void
    {
        Carbon::setTestNow($start);
        $this->replyAt = $reply;
        $this->interleave('/subscription/send.1', fn () => $this->optIn(), fn () => $this->notify(self::PHONE, 'UNREGISTERED', $event),
            function (bool $blocked): void {
                self::assertTrue($blocked, 'Callback ожидает подтверждения opt-in');
            });
        $this->notify(self::PHONE, 'UNREGISTERED', $event);
        $this->postJson('/subscriptions/status', ['subscriberId' => self::PHONE])->assertOk()->assertJsonPath('status', 'INACTIVE');
        $this->tick();
        self::assertSame([], $this->debits);
    }

    /** @return list<array{string,string,string}> */
    public static function overlappingWithdrawals(): array
    {
        return [
            ['2026-12-01 09:00:00.400000 UTC', '2026-12-01 09:00:04.700000 UTC', '2026-12-01T09:00:02.610000Z'],
            ['2026-12-01 09:00:00.400000 UTC', '2026-12-01 09:00:00.500000 UTC', '2026-12-01T09:00:00Z'],
        ];
    }

    public function test_точность_операторского_события_определяет_приоритет_отзыва(): void
    {
        $alias = 'alias-time-order';
        $this->notify($alias, 'REGISTERED', '2026-12-01T09:00:01.400000Z');
        $this->notify($alias, 'UNREGISTERED', '2026-12-01T09:00:01Z');
        $this->notify($alias, 'REGISTERED', '2026-12-01T09:00:01.800000Z');
        $this->postJson('/subscriptions/status', ['subscriberId' => $alias])->assertJsonPath('status', 'INACTIVE');
        $this->notify($alias, 'REGISTERED', '2026-12-01T09:00:02.050Z');
        $this->notify($alias, 'UNREGISTERED', '2026-12-01T09:00:02.020Z');
        $this->postJson('/subscriptions/status', ['subscriberId' => $alias])->assertJsonPath('status', 'ACTIVE');
    }

    public function test_заведомо_старый_отзыв_предыдущего_согласия_не_отключает_новое(): void
    {
        $this->optIn();
        $this->stop();
        Carbon::setTestNow('2026-12-01T09:01:00.400000Z');
        $this->optIn();
        $this->notify(self::PHONE, 'UNREGISTERED', '2026-12-01T09:01:00.100Z');
        $this->postJson('/subscriptions/status', ['subscriberId' => self::PHONE])->assertJsonPath('status', 'ACTIVE');
        $this->notify(self::PHONE, 'UNREGISTERED', '2026-12-01T09:01:00Z');
        $this->postJson('/subscriptions/status', ['subscriberId' => self::PHONE])->assertJsonPath('status', 'INACTIVE');
        $this->tick();
        self::assertSame([], $this->debits);
    }

    public function test_неоднозначная_регистрация_не_подтверждает_новое_согласие_после_таймаута(): void
    {
        $this->optIn();
        $this->stop();
        Carbon::setTestNow('2026-12-01T09:01:00.400000Z');
        $this->subscriptionReply = 'timeout';
        $this->postJson('/subscriptions/opt-in', ['msisdn' => self::PHONE])->assertServiceUnavailable();
        $this->notify(self::PHONE, 'REGISTERED', '2026-12-01T09:01:00Z');
        $this->postJson('/subscriptions/status', ['subscriberId' => self::PHONE])->assertJsonPath('status', 'INACTIVE');
        $this->tick();
        self::assertSame([], $this->debits);
        $this->notify(self::PHONE, 'REGISTERED', '2026-12-01T09:01:00.500Z');
        $this->postJson('/subscriptions/status', ['subscriberId' => self::PHONE])->assertJsonPath('status', 'ACTIVE');
        self::assertCount(3, $this->messages);
    }

    public function test_повтор_уведомления_из_прежней_версии_сохраняет_одну_доставку(): void
    {
        $at = '2026-12-01T09:02:00Z';
        $this->notify(self::PHONE, 'UNREGISTERED', $at);
        $oldKey = hash('sha256', json_encode(['mock', self::PHONE, 'UNREGISTERED', '2026-12-01 09:02:00.000000+00:00', 'daily', '1.0'], JSON_THROW_ON_ERROR));
        DB::table('subscription_notifications')->update(['fingerprint' => $oldKey]);
        $this->notify(self::PHONE, 'UNREGISTERED', $at);
        $this->assertDatabaseCount('subscription_notifications', 1);
        $this->postJson('/subscriptions/status', ['subscriberId' => self::PHONE])->assertJsonPath('status', 'INACTIVE');
    }

    #[DataProvider('withdrawalPrecision')]
    public function test_новый_интервал_отзыва_не_теряется_из_за_совпадения_начала(string $first, bool $firstAfterRegistration): void
    {
        $at = '2026-12-01T09:00:01.500000Z';
        if ($firstAfterRegistration) {
            $this->notify(self::PHONE, 'REGISTERED', $at);
        }
        $this->notify(self::PHONE, 'UNREGISTERED', $first);
        if (! $firstAfterRegistration) {
            $this->notify(self::PHONE, 'REGISTERED', $at);
        }
        $this->postJson('/subscriptions/status', ['subscriberId' => self::PHONE])->assertJsonPath('status', 'ACTIVE');
        $this->notify(self::PHONE, 'UNREGISTERED', '2026-12-01T09:00:01Z');
        $this->notify(self::PHONE, 'UNREGISTERED', '2026-12-01T11:00:01+02:00');
        $this->postJson('/subscriptions/status', ['subscriberId' => self::PHONE])->assertJsonPath('status', 'INACTIVE');
        $this->assertDatabaseCount('subscription_notifications', 3);
        $this->tick();
        self::assertSame([], $this->debits);
    }

    /** @return list<array{string,bool}> */
    public static function withdrawalPrecision(): array
    {
        return [['2026-12-01T09:00:01.000000Z', true], ['2026-12-01T09:00:01.0Z', false]];
    }

    #[DataProvider('explicitConfirmation')]
    public function test_подтвержденное_новое_согласие_не_наследует_границу_прежнего_отзыва(string $mode): void
    {
        $old = '2026-12-01T09:00:01Z';
        $this->notify(self::PHONE, 'UNREGISTERED', $old);
        Carbon::setTestNow('2026-12-01T09:00:01.400000Z');
        if ($mode === 'pending') {
            $this->subscriptionReply = 'timeout';
            $this->postJson('/subscriptions/opt-in', ['msisdn' => self::PHONE])->assertServiceUnavailable();
            $this->notify(self::PHONE, 'REGISTERED', '2026-12-01T09:00:01.500000Z');
        } else {
            $this->replyAt = '2026-12-01T09:00:01.500000Z';
            $this->optIn();
        }
        if ($mode === 'previous-build') {
            DB::table('subscribers')->where('address', self::PHONE)->update(['last_event_status' => 'UNREGISTERED', 'last_event_at' => '2026-12-01 09:00:01.999999+00']);
        }
        $this->notify(self::PHONE, 'UNREGISTERED', $old);
        $this->notify(self::PHONE, 'UNREGISTERED', '2026-12-01T09:00:01.100Z');
        $this->postJson('/subscriptions/status', ['subscriberId' => self::PHONE])->assertJsonPath('status', 'ACTIVE');
        $fresh = '2026-12-01T09:00:01.700000Z';
        $this->notify(self::PHONE, 'UNREGISTERED', $fresh);
        $this->notify(self::PHONE, 'UNREGISTERED', $fresh);
        $this->postJson('/subscriptions/status', ['subscriberId' => self::PHONE])->assertJsonPath('status', 'INACTIVE');
        $this->tick();
        self::assertSame([], $this->debits);
        self::assertCount(1, $this->messages);
    }

    /** @return list<array{string}> */
    public static function explicitConfirmation(): array
    {
        return [['http'], ['pending'], ['previous-build']];
    }

    public function test_утраченную_точность_прежнего_отзыва_учитывает_безопасно_один_раз(): void
    {
        $narrow = '2026-12-01T09:00:01.100000Z';
        $this->notify(self::PHONE, 'UNREGISTERED', $narrow);
        $oldKey = hash('sha256', json_encode(['mock', self::PHONE, 'UNREGISTERED', '2026-12-01 09:00:01.100000+00:00', 'daily', '1.0'], JSON_THROW_ON_ERROR));
        DB::table('subscription_notifications')->update(['fingerprint' => $oldKey]);
        $this->notify(self::PHONE, 'REGISTERED', '2026-12-01T09:00:01.150Z');
        $this->postJson('/subscriptions/status', ['subscriberId' => self::PHONE])->assertJsonPath('status', 'ACTIVE');
        $this->notify(self::PHONE, 'UNREGISTERED', $narrow);
        $this->notify(self::PHONE, 'UNREGISTERED', $narrow);
        $this->postJson('/subscriptions/status', ['subscriberId' => self::PHONE])->assertJsonPath('status', 'INACTIVE');
        $this->assertDatabaseCount('subscription_notifications', 2);
        $this->tick();
        self::assertSame([], $this->debits);
    }

    public function test_новый_более_узкий_отзыв_той_же_секунды_сверяется_с_началом_новой_эпохи(): void
    {
        $old = '2026-12-01T09:00:01Z';
        $this->notify(self::PHONE, 'UNREGISTERED', $old);
        Carbon::setTestNow('2026-12-01T09:00:01.070Z');
        $this->optIn();
        $this->notify(self::PHONE, 'UNREGISTERED', '2026-12-01T09:00:01.000Z');
        $this->notify(self::PHONE, 'UNREGISTERED', $old);
        $this->postJson('/subscriptions/status', ['subscriberId' => self::PHONE])->assertJsonPath('status', 'ACTIVE');
        $this->notify(self::PHONE, 'UNREGISTERED', '2026-12-01T09:00:01.0Z');
        $this->notify(self::PHONE, 'UNREGISTERED', '2026-12-01T09:00:01.0Z');
        $this->postJson('/subscriptions/status', ['subscriberId' => self::PHONE])->assertJsonPath('status', 'INACTIVE');
        $this->tick();
        self::assertSame([], $this->debits);
    }
}
