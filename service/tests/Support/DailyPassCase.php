<?php

declare(strict_types=1);

namespace Tests\Support;

use App\Jobs\Billing\ChargeSubscriberForDay;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

abstract class DailyPassCase extends TestCase
{
    use DatabaseMigrations;

    protected const string PHONE = 'tel:19995550101';

    /** @var list<string> */
    protected array $responses = [];

    /** @var list<array<string,mixed>> */
    protected array $debits = [];

    /** @var list<array<string,mixed>> */
    protected array $messages = [];

    /** @var list<string> */
    protected array $actions = [];

    protected ?string $probeDir = null;

    protected string $holdPath = '';

    protected bool $dropSms = false;

    protected ?string $subscriptionReply = null;

    protected ?string $replyAt = null;

    protected function setUp(): void
    {
        parent::setUp();
        Carbon::setTestNow('2026-12-01 09:00:00 UTC');
        config([
            'carrier.driver' => 'mock', 'carrier.mock.application_id' => 'test-application',
            'carrier.mock.password' => 'test-only', 'queue.default' => 'sync',
        ]);
        Http::preventStrayRequests();
        Http::fake(function (Request $request) {
            $data = array_filter($request->data(), is_string(...), ARRAY_FILTER_USE_KEY);
            $action = $data['action'] ?? null;
            if ($action !== null) {
                self::assertIsString($action);
            }
            $path = parse_url($request->url(), PHP_URL_PATH);
            if ($this->probeDir !== null && is_string($path)) {
                $tag = $path === '/subscription/send' ? $path.'.'.($action ?? '') : $path;
                file_put_contents($this->probeDir.'/wire', $tag."\n", FILE_APPEND | LOCK_EX);
                if ($this->holdPath === $tag) {
                    touch($this->probeDir.'/holding');
                    $this->awaitFile($this->probeDir.'/release');
                }
            }
            if (str_ends_with($request->url(), '/subscription/send')) {
                if ($this->replyAt !== null) {
                    Carbon::setTestNow($this->replyAt);
                }
                $this->actions[] = ($action ?? '');
                if ($this->subscriptionReply === 'timeout') {
                    throw new ConnectionException('Подтверждение потеряно');
                }
                if ($this->subscriptionReply === 'refused') {
                    return Http::response(['statusCode' => 'E1308', 'statusDetail' => 'Refused']);
                }

                return Http::response([
                    'version' => '1.0', 'requestId' => 'test-request', 'statusCode' => 'S1000', 'statusDetail' => 'Success',
                    'subscriptionStatus' => $request['action'] === '1' ? 'REGISTERED' : 'UNREGISTERED',
                ]);
            }
            if (str_ends_with($request->url(), '/sms/send')) {
                $this->messages[] = $data;
                if ($this->dropSms) {
                    throw new ConnectionException('Ответ MT потерян');
                }

                return Http::response(['statusCode' => 'S1000', 'statusDetail' => 'Success']);
            }
            if (! str_ends_with($request->url(), '/caas/direct/debit')) {
                throw new \LogicException('Непредусмотренный путь оператора');
            }
            $this->debits[] = $data;
            $code = array_shift($this->responses) ?? 'S1000';
            if ($code === 'timeout') {
                throw new ConnectionException('Нет ответа');
            }

            return Http::response([
                'externalTrxId' => $code === 'wrong-key' ? 'other' : $request['externalTrxId'],
                'statusCode' => in_array($code, ['wrong-key', 'empty-ref'], true) ? 'S1000' : $code,
                'statusDetail' => 'Test', 'referenceId' => $code === 'empty-ref' ? '' : 'operator-receipt',
                'internalTrxId' => 'test-internal', 'timeStamp' => now()->toIso8601String(),
            ]);
        });
    }

    /** Запускает два запроса с отдельными PG-соединениями и удерживает ответ первого оператора. */
    protected function interleave(string $holdPath, \Closure $first, \Closure $second, ?\Closure $whileHeld = null): void
    {
        $this->probeDir = sys_get_temp_dir().'/daily-pass-pest-'.bin2hex(random_bytes(8));
        mkdir($this->probeDir, 0700);
        $workers = [];
        try {
            $workers[] = $this->worker($first, $holdPath, 'first');
            $this->awaitFile($this->probeDir.'/holding');
            $workers[] = $this->worker($second, '', 'second');
            $this->awaitFile($this->probeDir.'/second-ready');
            $deadline = microtime(true) + 6;
            do {
                $rows = DB::select("select 1 from pg_stat_activity waiter
                    join pg_stat_activity holder on holder.pid = any(pg_blocking_pids(waiter.pid))
                    where waiter.application_name = ? and holder.application_name = ?
                    and waiter.wait_event_type = 'Lock' and waiter.wait_event = 'advisory'",
                    [$this->workerLabel('second'), $this->workerLabel('first')]);
                if ($rows !== []) {
                    break;
                }
                if (is_file($this->probeDir.'/second-done')) {
                    break;
                }
                usleep(10000);
            } while (microtime(true) < $deadline);
            self::assertTrue($rows !== [] || is_file($this->probeDir.'/second-done'), 'Второй процесс дошёл до блокировки или завершил проверку допуска');
            if ($whileHeld instanceof \Closure) {
                $whileHeld($rows !== []);
            }
            touch($this->probeDir.'/release');
            foreach ($workers as $pid) {
                pcntl_waitpid($pid, $status);
                self::assertIsInt($status);
                self::assertTrue(pcntl_wifexited($status) && pcntl_wexitstatus($status) === 0, 'Параллельный сценарий завершился успешно');
            }
        } finally {
            touch($this->probeDir.'/release');
            foreach ($workers as $pid) {
                pcntl_waitpid($pid, $status);
            }
        }
    }

    private function worker(\Closure $work, string $holdPath, string $name): int
    {
        DB::purge();
        $pid = pcntl_fork();
        if ($pid === -1) {
            throw new \RuntimeException('Не удалось запустить процесс');
        }
        if ($pid !== 0) {
            return $pid;
        }

        try {
            DB::select("select set_config('application_name', ?, false)", [$this->workerLabel($name)]);
            $this->holdPath = $holdPath;
            touch($this->probeDir.'/'.$name.'-ready');
            $work();
            touch($this->probeDir.'/'.$name.'-done');
            exit(0);
        } catch (\Throwable $error) {
            file_put_contents($this->probeDir.'/failure', $error::class);
            exit(1);
        }
    }

    private function workerLabel(string $role): string
    {
        return 'daily-pass-'.$role.'-'.basename((string) $this->probeDir);
    }

    private function awaitFile(string $file): void
    {
        $deadline = microtime(true) + 8;
        while (! is_file($file) && microtime(true) < $deadline) {
            if (is_file($this->probeDir.'/failure')) {
                self::fail('Первый процесс завершился до наблюдаемой отправки оператору');
            }
            usleep(10000);
        }
        self::assertFileExists($file, 'Достигнута управляемая точка исполнения');
    }

    /** @return list<string> */
    protected function wire(): array
    {
        return file($this->probeDir.'/wire', FILE_IGNORE_NEW_LINES) ?: [];
    }

    protected function selectedCharge(): void
    {
        $id = DB::table('subscribers')->where('address', self::PHONE)->value('id');
        self::assertIsInt($id);
        $job = new ChargeSubscriberForDay($id, now('UTC')->toDateString(), 'mock');
        app()->call([$job, 'handle']);
    }

    protected function tearDown(): void
    {
        if ($this->probeDir !== null) {
            foreach (glob($this->probeDir.'/*') ?: [] as $file) {
                unlink($file);
            }
            rmdir($this->probeDir);
        }
        Carbon::setTestNow();
        parent::tearDown();
    }

    protected function optIn(): void
    {
        $this->postJson('/subscriptions/opt-in', ['msisdn' => self::PHONE])->assertOk()
            ->assertJsonPath('status', 'ACTIVE');
    }

    protected function tick(): void
    {
        self::assertTrue(array_key_exists('daily-pass:charge', Artisan::all()), 'Команда запуска суточного списания зарегистрирована');
        self::assertSame(0, Artisan::call('daily-pass:charge'));
    }

    protected function stop(): void
    {
        $this->postJson('/callbacks/sms', ['applicationId' => 'test-application',
            'sourceAddress' => self::PHONE, 'message' => 'STOP', 'encoding' => '0', 'version' => '1.0'])
            ->assertOk()->assertExactJson(['statusCode' => 'S1000', 'statusDetail' => 'Success']);
    }

    protected function notify(string $subscriber, string $status, string $time): void
    {
        $this->postJson('/callbacks/subscription', ['applicationId' => 'test-application',
            'subscriberId' => $subscriber, 'frequency' => 'daily', 'status' => $status,
            'timeStamp' => $time, 'version' => '1.0'])
            ->assertOk()->assertExactJson(['statusCode' => 'S1000', 'statusDetail' => 'Success']);
    }
}
