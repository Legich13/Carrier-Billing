<?php

declare(strict_types=1);

use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Log;
use Monolog\Handler\TestHandler;
use Monolog\Logger;
use Symfony\Component\Process\InputStream;
use Symfony\Component\Process\Process;

use function Pest\Laravel\assertDatabaseCount;
use function Pest\Laravel\postJson;

uses(DatabaseMigrations::class);

/** Образец запроса к оператору со стабильным синтетическим псевдонимом.
 * @return array<string,string>
 */
function operatorDebitPayload(): array
{
    return ['applicationId' => Config::string('carrier.application_id'), 'password' => Config::string('carrier.password'),
        'subscriberId' => 'opaque-ledger-handle', 'externalTrxId' => 'day-one', 'amount' => '5.00',
        'currency' => 'XTS', 'paymentInstrumentName' => 'Mobile Account'];
}

test('повтор после отказа и успешной оплаты даёт одну операторскую ссылку', function (): void {
    Artisan::call('db:seed', ['--force' => true]);
    $data = operatorDebitPayload();
    postJson('/caas/direct/debit', $data)->assertOk()->assertJsonPath('statusCode', 'S1000')
        ->assertJsonStructure(['externalTrxId', 'internalTrxId', 'referenceId', 'timeStamp', 'statusDetail']);
    postJson('/caas/direct/debit', $data)->assertOk()->assertJsonPath('statusCode', 'E1337')->assertJsonMissingPath('referenceId');
    $data['externalTrxId'] = 'day-two';
    foreach (['E1326', 'E1318', 'E1308', 'E1337', 'S1000'] as $code) {
        expect(Artisan::call('mock:debit-code', ['code' => $code]))->toBe(0);
        postJson('/caas/direct/debit', $data)->assertOk()->assertJsonPath('statusCode', $code)->assertJsonPath('externalTrxId', 'day-two');
    }
    expect(Artisan::call('mock:journal', ['subscriberId' => $data['subscriberId']]))->toBe(0);
    $journal = json_decode(Artisan::output(), true, flags: JSON_THROW_ON_ERROR);
    expect($journal)->toMatchArray(['debitAttempts' => 7, 'successfulDebits' => 2]);
});

test('некорректная сумма и посторонние реквизиты отклоняются до записи', function (): void {
    $data = operatorDebitPayload();
    foreach (['5', '5.0', '5.000', '-5.00', '0.00', 5.00] as $amount) {
        postJson('/caas/direct/debit', [...$data, 'amount' => $amount])->assertUnprocessable();
    }
    postJson('/caas/direct/debit', [...$data, 'password' => ''])->assertForbidden();
    assertDatabaseCount('mock_debits', 0);
});

test('два независимых исполнителя вызывают списание с одним ключом', function (): void {
    Artisan::call('db:seed', ['--force' => true]);
    $script = <<<'WORKER'
    require 'vendor/autoload.php';
    $app = require 'bootstrap/app.php';
    $kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
    $kernel->bootstrap();
    fwrite(STDOUT, "ready\n");
    fgets(STDIN);
    $fields = ['applicationId' => config('carrier.application_id'), 'password' => config('carrier.password'),
        'externalTrxId' => 'contended', 'subscriberId' => 'opaque-ledger-handle', 'amount' => '5.00',
        'currency' => 'XTS', 'paymentInstrumentName' => 'Mobile Account'];
    $request = Illuminate\Http\Request::create('/caas/direct/debit', 'POST', [], [], [],
        ['CONTENT_TYPE'=>'application/json', 'HTTP_ACCEPT'=>'application/json'], json_encode($fields));
    $response = $kernel->handle($request);
    echo json_decode($response->getContent(), true)['statusCode'] ?? $response->getStatusCode();
    WORKER;
    $workers = [];
    $inputs = [];
    try {
        for ($i = 0; $i < 2; $i++) {
            $input = new InputStream;
            $worker = new Process([PHP_BINARY, '-r', $script], base_path(), ['APP_ENV' => 'testing', 'DB_DATABASE' => Config::string('database.connections.pgsql.database')], $input, 20);
            $worker->start();
            $workers[] = $worker;
            $inputs[] = $input;
        }
        foreach ($workers as $worker) {
            $worker->waitUntil(static fn (string $type, string $message): bool => str_contains($message, "ready\n"));
        }
        foreach ($inputs as $input) {
            $input->write("\n");
            $input->close();
        }
        $codes = [];
        foreach ($workers as $worker) {
            expect($worker->wait())->toBe(0);
            $codes[] = trim(str_replace("ready\n", '', $worker->getOutput()));
        }
        expect($codes)->toEqualCanonicalizing(['S1000', 'E1337']);
    } finally {
        foreach ($workers as $worker) {
            $worker->stop();
        }
    }
});

test('ключ дедупликации принадлежит аккаунту оператора', function (): void {
    Artisan::call('db:seed', ['--force' => true]);
    $request = operatorDebitPayload();
    postJson('/caas/direct/debit', $request)->assertOk()->assertJsonPath('statusCode', 'S1000');
    Config::set('carrier.application_id', 'independent-test-profile');
    postJson('/caas/direct/debit', [...$request, 'applicationId' => Config::string('carrier.application_id')])
        ->assertOk()->assertJsonPath('statusCode', 'S1000');
});

test('сумма должна находиться в JSON и идентификатор не содержит управляющих байтов', function (): void {
    Artisan::call('db:seed', ['--force' => true]);
    $request = operatorDebitPayload();
    $noAmount = $request;
    unset($noAmount['amount']);
    postJson('/caas/direct/debit?amount=5.00', $noAmount)->assertUnprocessable();
    postJson('/caas/direct/debit', [...$request, 'subscriberId' => "alias\0cut"])->assertUnprocessable();
    postJson('/caas/direct/debit', [...$request, 'externalTrxId' => "bad\nkey"])->assertUnprocessable();
    assertDatabaseCount('mock_debits', 0);
});

test('ошибка БД сохраняет SQLSTATE без значения параметра и трассировки SQL', function (): void {
    $sink = new TestHandler;
    Log::swap(new Illuminate\Log\Logger(new Logger('mock-test', [$sink])));
    $marker = 'synthetic-sql-marker';
    $error = new QueryException('pgsql', 'select ?', [$marker], new PDOException('storage failure', 23505));
    report($error);
    $records = $sink->getRecords();
    expect($records)->toHaveCount(1)
        ->and(str_contains($records[0]->message, $marker))->toBeFalse()
        ->and($records[0]->context)->toBe(['sqlstate' => '23505']);
});
