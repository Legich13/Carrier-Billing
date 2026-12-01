<?php

declare(strict_types=1);

final class BillingSmokeFailure extends RuntimeException {}

/** Assertions for two independent applications running in a disposable Compose project. */
function verify(bool $condition, string $message): void
{
    if (!$condition) {
        throw new BillingSmokeFailure($message);
    }
}

/** Bound the decision time by dispatch and observation. The retry must fit in the original UTC day. */
function balanceRetryStates(string $sentAt, string $observedAt, string $day): array
{
    $cutoff = new DateTimeImmutable($day.'T23:30:00Z');
    $sent = new DateTimeImmutable($sentAt);
    $observed = new DateTimeImmutable($observedAt);
    verify($sent->setTimezone(new DateTimeZone('UTC'))->format('Y-m-d') === $day, 'Attempt belongs to another billing day.');
    if ($sent >= $cutoff) {
        return ['expired'];
    }
    // A reply received across the cutoff could have been committed on either side.
    return $observed < $cutoff ? ['retry'] : ['retry', 'expired'];
}

/** Report only protocol enums and counters while a financial observation is pending. */
function waitForAudit(string $operation, array $audit, array $expected): void
{
    if (in_array($audit['status'], $expected, true)) {
        return;
    }
    $states = ['none', 'pending', 'sending', 'retry', 'succeeded', 'suspended', 'expired', 'reconciliation', 'skipped'];
    $observed = in_array($audit['status'], $states, true) ? $audit['status'] : 'unrecognized';
    $attempts = $audit['attempts'];
    $last = $attempts === [] ? null : $attempts[array_key_last($attempts)]['statusCode'];
    $codes = ['S1000', 'E1326', 'E1308', 'E1318', 'E1337', 'transport_unknown'];
    $code = in_array($last, $codes, true) ? $last : ($last === null ? 'none' : 'unrecognized');
    fwrite(STDERR, "$operation expected=".implode('/', $expected)." observed=$observed attempts=".count($attempts)." last_code=$code\n");
    if (in_array($observed, ['succeeded', 'suspended', 'expired', 'reconciliation', 'skipped', 'unrecognized'], true)) {
        exit(1);
    }
    exit(42);
}

function httpJson(string $path, array $payload, int $expectedStatus = 200): array
{
    $wire = json_encode($payload, JSON_THROW_ON_ERROR);
    $options = ['http' => [
        'method' => 'POST', 'header' => "Content-Type: application/json\r\nAccept: application/json",
        'content' => $wire, 'ignore_errors' => true, 'timeout' => 15, 'follow_location' => 0,
    ]];
    $result = file_get_contents('http://gateway:8080'.$path, false, stream_context_create($options));
    $headers = http_get_last_response_headers() ?: [];
    $observed = (int) (explode(' ', $headers[0] ?? '')[1] ?? 0);
    verify($observed === $expectedStatus, 'Unexpected service HTTP status '.$observed.' for '.explode('?', $path)[0].' (expected '.$expectedStatus.').');
    return json_decode((string) $result, true, flags: JSON_THROW_ON_ERROR);
}

function artisanJson(string $command, array $args = [], string $input = ''): array
{
    $process = proc_open([PHP_BINARY, 'artisan', $command, ...$args], [
        ['pipe', 'r'], ['pipe', 'w'], ['pipe', 'w'],
    ], $pipes);
    verify(is_resource($process), 'Cannot start CLI.');
    fwrite($pipes[0], $input);
    fclose($pipes[0]);
    $output = stream_get_contents($pipes[1]);
    fclose($pipes[1]);
    stream_get_contents($pipes[2]);
    fclose($pipes[2]);
    verify(proc_close($process) === 0, 'CLI invocation failed: '.$command);
    return json_decode(trim((string) $output), true, flags: JSON_THROW_ON_ERROR);
}

/** Release both real HTTP writers together after their inserts reach PostgreSQL. */
function concurrentRegistration(string $subscriber): void
{
    require getcwd().'/vendor/autoload.php';
    $app = require getcwd().'/bootstrap/app.php';
    $app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
    $db = Illuminate\Support\Facades\DB::connection();
    $db->beginTransaction();
    $requests = [];
    try {
        $db->statement('LOCK TABLE subscribers IN SHARE MODE');
        $clientCode = <<<'CLIENT'
$context = stream_context_create(['http' => ['method' => 'POST',
    'header' => "Content-Type: application/json\r\nAccept: application/json",
    'content' => stream_get_contents(STDIN), 'timeout' => 25, 'ignore_errors' => true]]);
$response = @file_get_contents('http://gateway:8080/subscriptions/opt-in', false, $context);
exit((json_decode((string) $response, true)['status'] ?? '') === 'ACTIVE' ? 0 : 1);
CLIENT;
        for ($n = 0; $n < 2; $n++) {
            $child = proc_open([PHP_BINARY, '-r', $clientCode], [['pipe', 'r'], STDOUT, STDERR], $pipes);
            verify(is_resource($child), 'Cannot launch test HTTP client.');
            fwrite($pipes[0], json_encode(['msisdn' => $subscriber], JSON_THROW_ON_ERROR));
            fclose($pipes[0]);
            $requests[] = $child;
        }
        $expires = microtime(true) + 12;
        do {
            $waiting = $db->selectOne("SELECT count(*) AS waiting FROM pg_locks WHERE relation = 'subscribers'::regclass AND mode = 'RowExclusiveLock' AND NOT granted");
            if ((int) $waiting->waiting >= 2) {
                break;
            }
            usleep(50000);
        } while (microtime(true) < $expires);
        verify((int) $waiting->waiting >= 2, 'Concurrent registration did not reach both insert barriers.');
        $db->commit();
    } finally {
        if ($db->transactionLevel() > 0) {
            $db->rollBack();
        }
        $results = array_map(proc_close(...), $requests);
    }
    verify($results === [0, 0], 'Concurrent opt-in did not return ACTIVE twice.');
}

/** A private in-process relay kills this disposable worker only after mock returned its committed success. */
function crashWorker(string $subscriber): never
{
    $listener = stream_socket_server('tcp://127.0.0.1:0');
    verify(is_resource($listener), 'Cannot start test relay.');
    $port = stream_socket_get_name($listener, false);
    $workerPid = getmypid();
    verify($workerPid > 1, 'The disposable worker must run beneath container init.');
    $pid = pcntl_fork();
    verify($pid >= 0, 'Cannot fork test relay.');
    if ($pid === 0) {
        while ($socket = @stream_socket_accept($listener, 20)) {
            stream_set_timeout($socket, 10);
            $request = trim((string) fgets($socket));
            $target = explode(' ', $request)[1] ?? '';
            verify(parse_url($target, PHP_URL_HOST) === 'gateway' && parse_url($target, PHP_URL_PORT) === 8081, 'Unexpected test proxy destination.');
            $path = parse_url($target, PHP_URL_PATH);
            verify(in_array($path, ['/sms/send', '/subscription/send', '/caas/direct/debit'], true), 'Unknown relay operation.');
            $length = 0;
            while (($header = fgets($socket)) !== false && trim($header) !== '') {
                if (stripos($header, 'Content-Length:') === 0) {
                    $length = (int) trim(substr($header, strlen('Content-Length:')));
                }
                if (stripos($header, 'Expect: 100-continue') === 0) {
                    fwrite($socket, "HTTP/1.1 100 Continue\r\n\r\n");
                }
            }
            verify($length > 0 && $length < 65536, 'Invalid relay payload length.');
            $body = stream_get_contents($socket, $length);
            $payload = json_decode((string) $body, true, flags: JSON_THROW_ON_ERROR);
            $context = stream_context_create(['http' => [
                'method' => 'POST', 'header' => "Content-Type: application/json\r\nAccept: application/json",
                'content' => $body, 'timeout' => 7, 'ignore_errors' => true, 'follow_location' => 0,
            ]]);
            $result = file_get_contents('http://gateway:8081'.$path, false, $context);
            verify(is_string($result), 'Mock did not return a response to the relay.');
            $reply = json_decode($result, true, flags: JSON_THROW_ON_ERROR);
            if ($path === '/caas/direct/debit' && $payload['subscriberId'] === $subscriber && $reply['statusCode'] === 'S1000') {
                verify(is_string($reply['referenceId']) && $reply['referenceId'] !== '', 'Missing operator confirmation.');
                fwrite(STDERR, "Mock committed the test debit. Terminating the disposable worker before delivery.\n");
                verify(posix_kill($workerPid, SIGKILL), 'Cannot interrupt test worker.');
                exit(0);
            }
            fwrite($socket, "HTTP/1.1 200 OK\r\nContent-Type: application/json\r\nConnection: close\r\nContent-Length: ".strlen($result)."\r\n\r\n".$result);
            fclose($socket);
        }
        exit(1);
    }

    fclose($listener);
    // Proxy the transport while preserving the logical carrier account and base URL.
    putenv('NO_PROXY=');
    putenv('no_proxy=');
    putenv('HTTP_PROXY=http://'.$port);
    putenv('http_proxy=http://'.$port);
    pcntl_exec(PHP_BINARY, ['artisan', 'queue:work', 'redis', '--sleep=1', '--timeout=20', '--max-time=35', '--quiet']);
    throw new RuntimeException('Cannot start disposable worker.');
}

[$script, $action] = $argv;
$subscriber = $argv[2] ?? '';
try {
    switch ($action) {
        case 'concurrent-registration':
            concurrentRegistration($subscriber);
            break;
        case 'opt-in':
            foreach ([1, 2] as $delivery) {
                verify((httpJson('/subscriptions/opt-in', ['msisdn' => $subscriber])['status'] ?? null) === 'ACTIVE', 'Opt-in must return ACTIVE.');
            }
            break;
        case 'status':
            verify((httpJson('/subscriptions/status', ['subscriberId' => $subscriber])['status'] ?? null) === $argv[3], 'Unexpected subscription status.');
            break;
        case 'invalid':
            $response = httpJson('/subscriptions/status?probe='.$subscriber, ['subscriberId' => ['invalid' => $subscriber]], 422);
            verify(!str_contains(json_encode($response), $subscriber), 'Validation response disclosed input.');
            break;
        case 'cutoff-cases':
            $day = '2026-12-01';
            verify(balanceRetryStates($day.'T23:29:59Z', $day.'T23:29:59Z', $day) === ['retry'], 'Wrong state one second before cutoff.');
            verify(balanceRetryStates($day.'T23:30:00Z', $day.'T23:30:00Z', $day) === ['expired'], 'Wrong state at cutoff.');
            verify(balanceRetryStates($day.'T23:29:59Z', $day.'T23:30:00Z', $day) === ['retry', 'expired'], 'Wrong states for a response spanning the cutoff.');
            break;
        case 'audit-code':
            $audit = artisanJson('daily-pass:audit', [], json_encode(['subscriberId' => $subscriber, 'billingDay' => $argv[3]], JSON_THROW_ON_ERROR));
            $code = $argv[4];
            $expected = $code === 'E1326' ? ['retry', 'expired'] : ['suspended'];
            $first = $audit['attempts'][0] ?? null;
            if ($code === 'E1326' && $first !== null) {
                $expected = balanceRetryStates($first['timestamp'], gmdate('c'), $argv[3]);
            }
            waitForAudit($action, $audit, $expected);
            verify(count($audit['attempts']) === 1 && $first['statusCode'] === $code && $audit['referenceId'] === null, 'Unexpected failed attempt audit.');
            echo 'audit-code observed='.$audit['status']." attempts=1 code=$code\n";
            break;
        case 'audit':
            $audit = artisanJson('daily-pass:audit', [], json_encode(['subscriberId' => $subscriber, 'billingDay' => $argv[3]], JSON_THROW_ON_ERROR));
            waitForAudit($action, $audit, [$argv[4]]);
            $attempts = $audit['attempts'];
            $ids = array_column($attempts, 'externalTrxId');
            verify(count(array_unique($ids)) === 1 && $ids[0] === $audit['externalTrxId'], 'Unstable payment key.');
            if ($argv[4] === 'succeeded') {
                verify(count($attempts) === 1 && $attempts[0]['statusCode'] === 'S1000' && $audit['referenceId'] !== '', 'Unconfirmed payment in audit.');
                echo $audit['referenceId'];
            } else {
                verify(count($attempts) === 2 && $attempts[1]['statusCode'] === 'E1337' && $audit['referenceId'] === null, 'Unexpected recovery result.');
            }
            break;
        case 'journal':
            $journal = artisanJson('mock:journal', [$subscriber]);
            if (count($journal['sms']) < (int) $argv[3] || $journal['successfulDebits'] < 1) {
                fwrite(STDERR, 'journal expected_sms='.(int) $argv[3].' observed_sms='.count($journal['sms'])
                    .' expected_attempts='.(int) $argv[4].' observed_attempts='.(int) $journal['debitAttempts']
                    .' expected_successes=1 observed_successes='.(int) $journal['successfulDebits']."\n");
                exit(42);
            }
            verify($journal['registrationRequests'] === 1 && $journal['successfulDebits'] === 1 && count($journal['referenceIds']) === 1, 'Unexpected mock debit count.');
            verify($journal['debitAttempts'] === (int) $argv[4] && count($journal['sms']) === (int) $argv[3], 'Duplicate debit or SMS.');
            $reference = $journal['referenceIds'][0];
            if (isset($argv[5])) {
                verify($reference === $argv[5], 'Operator reference changed.');
                verify(count(array_filter($journal['sms'], fn ($sms) => str_contains($sms, $reference))) === 1, 'Missing or duplicated SMS receipt.');
            } else {
                verify(count(array_filter($journal['sms'], fn ($sms) => str_contains($sms, $reference))) === 0, 'Unconfirmed payment produced a receipt.');
            }
            break;
        case 'crash-worker':
            crashWorker($subscriber);
        case 'private-storage':
            require getcwd().'/vendor/autoload.php';
            $app = require getcwd().'/bootstrap/app.php';
            $app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
            $markers = [$subscriber, config('carrier.mock.password') ?? config('carrier.password'), config('carrier.mock.application_id') ?? config('carrier.application_id')];
            $jobs = Illuminate\Support\Facades\DB::table('failed_jobs')->get(['payload','exception'])->toJson();
            $queue = Illuminate\Support\Facades\Redis::connection();
            $name = 'queues:'.config('queue.connections.redis.queue');
            $pending = array_merge($queue->lrange($name, 0, -1), $queue->zrange($name.':delayed', 0, -1), $queue->zrange($name.':reserved', 0, -1));
            $text = $jobs.implode('', $pending);
            foreach ($markers as $needle) {
                verify(is_string($needle) && $needle !== '' && !str_contains($text, $needle), 'Private data in persisted job payload.');
            }
            break;
        default:
            throw new RuntimeException('Unknown smoke operation.');
    }
} catch (Throwable $error) {
    $detail = $error instanceof BillingSmokeFailure ? $error->getMessage() : get_class($error);
    fwrite(STDERR, "Billing smoke failed ($action): $detail\n");
    exit(1);
}
