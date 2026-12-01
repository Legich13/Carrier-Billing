#!/bin/sh
# This check owns and removes only the fresh Compose project it creates.
set -eu
case "${1:-}" in
    ''|quality) ;;
    *) echo 'Usage: infra/smoke.sh [quality]' >&2; exit 2 ;;
esac
cd "$(dirname "$0")/.."
scratch=$(mktemp -d "${TMPDIR:-/tmp}/daily-pass-smoke.XXXXXXXX")
project="daily-pass-smoke-$(basename "$scratch" | cut -d. -f2 | tr '[:upper:]' '[:lower:]')"
export COMPOSE_PROJECT_NAME="$project" SERVICE_PORT="${SMOKE_SERVICE_PORT:-0}" MOCK_PORT="${SMOKE_MOCK_PORT:-0}"
export CARRIER_DRIVER=mock CARRIER_ADAPTER=assignment APP_ENV=local
unset CARRIER_OPERATOR_BASE_URL CARRIER_OPERATOR_APPLICATION_ID CARRIER_OPERATOR_PASSWORD SEED_DEMO_DATA
compose() { docker compose "$@"; }
cold_start_pid=
cleanup() {
    result=$?
    set +e
    compose down -v --remove-orphans --rmi local >/dev/null
    docker image rm "${project}-php:local" >/dev/null 2>&1
    if [ -n "$cold_start_pid" ]; then wait "$cold_start_pid" 2>/dev/null; fi
    rm -f "$scratch/cold-start.log" "$scratch/stopped-seed.log" "$scratch/billing-wait.log"
    rmdir "$scratch"
    exit "$result"
}
trap cleanup EXIT
trap 'exit 1' HUP INT TERM

check_app() {
    compose exec -T --user www-data "$1" php /dev/stdin "$1" "$2" <<'PHP'
<?php

use Illuminate\Contracts\Console\Kernel;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Queue;

require getcwd().'/vendor/autoload.php';
$laravel = require getcwd().'/bootstrap/app.php';
$laravel->make(Kernel::class)->bootstrap();
set_exception_handler(static function (Throwable $error): never {
    fwrite(STDERR, "Application storage or isolation check failed.\n");
    exit(1);
});

[$script, $name, $phase] = $argv;
$isService = $name === 'service';
$peer = $isService ? 'platform-mock' : 'service';
$peerUrl = $isService ? 'http://gateway:8081' : 'http://gateway:8080';
$health = json_decode(file_get_contents($peerUrl.'/up'), true, flags: JSON_THROW_ON_ERROR);
if (($health['application'] ?? null) !== $peer || ($health['status'] ?? null) !== 'ok') {
    throw new RuntimeException('Peer application health check failed.');
}

$dbName = $isService ? 'daily_pass_service' : 'daily_pass_mock';
$peerDb = $isService ? 'daily_pass_mock' : 'daily_pass_service';
$current = DB::selectOne('SELECT current_database() AS db, current_user AS role,
    has_database_privilege(current_user, ?, \'CONNECT\') AS peer_access', [$peerDb]);
if ($current->db !== $dbName || $current->role !== $dbName || $current->peer_access) {
    throw new RuntimeException('PostgreSQL role isolation failed.');
}

$queue = Queue::connection('redis');
if (config('queue.connections.redis.queue') !== $name) {
    throw new RuntimeException('Unexpected default Redis queue.');
}
if ($phase === 'write') {
    if ($queue->size('foundation-smoke') !== 0) {
        throw new RuntimeException('Redis queue namespace collision.');
    }
    $queue->pushRaw(json_encode(['id' => $name, 'attempts' => 0, 'data' => ['marker' => $name]], JSON_THROW_ON_ERROR), 'foundation-smoke');
    if (Cache::has('foundation-smoke')) {
        throw new RuntimeException('Redis cache isolation failed.');
    }
    Cache::forever('foundation-smoke', $name);
    DB::statement('CREATE TABLE foundation_smoke (marker text NOT NULL)');
    DB::table('foundation_smoke')->insert(['marker' => Crypt::encryptString($name)]);
} elseif (Cache::get('foundation-smoke') !== $name
    || Crypt::decryptString(DB::table('foundation_smoke')->value('marker')) !== $name) {
    throw new RuntimeException('State or application key changed after restart.');
}
if ($phase === 'read') {
    $job = $queue->pop('foundation-smoke');
    if ($job === null || ($job->payload()['data']['marker'] ?? null) !== $name) {
        throw new RuntimeException('Redis queue did not retain the application message.');
    }
    $job->delete();
}
PHP
}

wait_published_health() {
    for port in 8080 8081; do
        address=$(compose port gateway "$port")
        remaining=25
        until curl --noproxy '*' -fsS "http://$address/up" >/dev/null 2>&1; do
            remaining=$((remaining - 1))
            [ "$remaining" -gt 0 ] || { echo "Published /up stayed unavailable on port $port." >&2; return 1; }
            sleep 1
        done
    done
}

check_published_routes() {
    for port in 8080 8081; do
        address=$(compose port gateway "$port")
        if [ "$port" = 8080 ]; then app_name=service; else app_name=platform-mock; fi
        curl --noproxy '*' -fsS "http://$address/up" | grep -Fq "\"application\":\"$app_name\""
        curl --noproxy '*' -fsS "http://$address/api/docs/openapi.json" | grep -Fq "$app_name.health"
        curl --noproxy '*' -fsS "http://$address/scalar" >/dev/null
    done
    address=$(compose port gateway 8080)
    for page in docs/ docs/architecture/layers/ docs/architecture/carrier/ docs/development/seeding/ docs/development/tdd/ docs/development/linting/; do
        curl --noproxy '*' -fsS "http://$address/$page" >/dev/null
    done
}

check_carrier_profile() {
    compose exec -T --user www-data service php /dev/stdin "$1" <<'PHP'
<?php
use App\Billing\Contracts\CarrierConnection;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Support\Facades\Http;

require getcwd().'/vendor/autoload.php';
$app = require getcwd().'/bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();
set_exception_handler(static function (Throwable $error): never {
    fwrite(STDERR, "Carrier profile or probe check failed.\n");
    exit(1);
});
if (config('carrier.driver') !== $argv[1]) {
    throw new RuntimeException('Unexpected configuration profile.');
}
if ($argv[1] === 'operator') {
    if (config('app.env') !== 'production') {
        throw new RuntimeException('Unexpected environment for the external profile.');
    }
    Http::preventStrayRequests();
    Http::fake(['https://example.invalid/smoke/up' => Http::response(['status' => 'ok'])]);
}
if (!$app->make(CarrierConnection::class)->probe()) {
    throw new RuntimeException('Carrier adapter probe failed.');
}
PHP
}

printf '%s\n' 'Cold start with docker compose up on fresh volumes.'
docker compose up > "$scratch/cold-start.log" 2>&1 &
cold_start_pid=$!
elapsed=0
until compose exec -T gateway sh -ec '
    wget -qO /dev/null http://127.0.0.1:8080/up
    wget -qO /dev/null http://127.0.0.1:8081/up
' 2>/dev/null; do
    if ! kill -0 "$cold_start_pid" 2>/dev/null || [ "$elapsed" -ge 600 ]; then
        tail -40 "$scratch/cold-start.log" >&2
        exit 1
    fi
    sleep 2
    elapsed=$((elapsed + 2))
done

# All billing data and worker termination belong to this disposable Compose project.
billing_probe() {
    target=$1
    shift
    compose exec -T --user www-data "$target" php /dev/stdin "$@" < infra/billing-smoke.php
}

billing_wait() {
    count=0
    while :; do
        if billing_probe "$@" 2>"$scratch/billing-wait.log"; then return; else code=$?; fi
        if [ "$code" -ne 42 ] || [ "$count" -ge 55 ]; then
            cat "$scratch/billing-wait.log" >&2
            echo "Billing observation failed for $1/$2 after $((count + 1)) checks." >&2
            return 1
        fi
        count=$((count + 1))
        sleep 2
    done
}

run_financial_smoke() {
    billing_probe service cutoff-cases
    for target in dev-charge-daily dev-mock-debit-code dev-mock-notify dev-mock-mo dev-mock-journal; do
        if ! make -n "$target" >/dev/null; then
            echo 'Documented business Make command is missing.' >&2
            return 1
        fi
    done
    for process in worker scheduler; do
        if ! compose config --services | grep -Fxq "$process"; then
            echo 'Cold start must launch the billing worker and scheduler.' >&2
            return 1
        fi
        starts=0
        until compose ps --services --status running | grep -Fxq "$process"; do
            [ "$starts" -lt 30 ] || { echo 'Billing background process did not start.' >&2; return 1; }
            starts=$((starts + 1))
            sleep 1
        done
    done
    billing_probe service concurrent-registration "$racing"
    make dev-mock-mo mock_subscriber="$racing" mock_message=STOP >/dev/null
    verify_private_logs
    billing_probe service opt-in "$happy"
    event_time=$(date -u '+%Y-%m-%dT%H:%M:%SZ')
    for delivery in 1 2; do
        make dev-mock-notify mock_subscriber="$happy" mock_status=REGISTERED mock_timestamp="$event_time" >/dev/null
    done
    reference=$(billing_wait service audit "$happy" "$billing_day" succeeded)
    billing_wait platform-mock journal "$happy" 2 1 "$reference"
    make dev-charge-daily >/dev/null
    make dev-mock-mo mock_subscriber="$happy" mock_message=STOP >/dev/null
    billing_probe service status "$happy" INACTIVE
    billing_wait platform-mock journal "$happy" 3 1 "$reference"
    make dev-mock-notify mock_subscriber="$happy" mock_status=REGISTERED mock_timestamp="$event_time" >/dev/null
    billing_probe service status "$happy" INACTIVE
    for carrier_result in E1326 E1308; do
        if [ "$carrier_result" = E1326 ]; then probe_sub=tel:72000000000003
        else probe_sub=tel:72000000000004; fi
        make dev-mock-debit-code mock_code="$carrier_result" >/dev/null
        billing_probe service opt-in "$probe_sub"
        make dev-charge-daily >/dev/null
        billing_wait service audit-code "$probe_sub" "$billing_day" "$carrier_result"
        if [ "$carrier_result" = E1308 ]; then billing_probe service status "$probe_sub" SUSPENDED; fi
        make dev-mock-mo mock_subscriber="$probe_sub" mock_message=STOP >/dev/null
    done
    make dev-mock-debit-code mock_code=S1000 >/dev/null
    billing_probe service invalid "$canary"
    verify_private_logs
    compose stop worker scheduler >/dev/null
    billing_probe service opt-in "$crash"
    make dev-charge-daily >/dev/null
    billing_probe service private-storage "$crash"
    if compose run --rm --no-deps --pull never -T --user www-data worker php /dev/stdin crash-worker "$crash" < infra/billing-smoke.php; then
        echo 'Test worker survived a committed charge with a withheld response.' >&2
        return 1
    else
        code=$?
        [ "$code" -eq 137 ] || { echo 'Test worker failed before the controlled interruption.' >&2; return 1; }
    fi
    compose start worker scheduler >/dev/null
    billing_wait service audit "$crash" "$billing_day" reconciliation
    billing_wait platform-mock journal "$crash" 1 2
    make dev-mock-mo mock_subscriber="$crash" mock_message=STOP >/dev/null
}

verify_financial_restart() {
    make dev-charge-daily >/dev/null
    billing_probe service status "$happy" INACTIVE
    preserved=$(billing_wait service audit "$happy" "$billing_day" succeeded)
    [ "$preserved" = "$reference" ] || { echo 'Restart changed payment reference.' >&2; return 1; }
    billing_wait platform-mock journal "$happy" 3 1 "$reference"
    billing_wait service audit "$crash" "$billing_day" reconciliation
    for target in service platform-mock; do
        billing_probe "$target" private-storage "$happy"
    done
    verify_private_logs
}

verify_private_logs() {
    compose logs --no-color | compose exec -T --user www-data service php -r '
        require getcwd()."/vendor/autoload.php";
        $app = require getcwd()."/bootstrap/app.php";
        $app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
        $log = stream_get_contents(STDIN);
        if (!str_contains($log, "gateway") || !str_contains($log, "postgres")) {
            throw new RuntimeException("Compose log sources missing from privacy check.");
        }
        foreach ([...array_slice($argv, 1), config("carrier.mock.application_id"), config("carrier.mock.password")] as $marker) {
            if (!is_string($marker) || $marker === "" || str_contains($log, $marker)) {
                throw new RuntimeException("Private data in Compose logs.");
            }
        }' "$canary" "$happy" "$crash" "$racing"
}
# The two live-worker experiments verify a single day's delivery and crash recovery.
# Near midnight, start them in the next day so the scheduled next daily charge is a separate scenario.
until_rollover=$((86400 - $(date -u +%s) % 86400))
if [ "$until_rollover" -le 300 ]; then
    echo 'Waiting for the next UTC billing day before the single-day worker scenarios.'
    while [ "$until_rollover" -gt 30 ]; do
        sleep 30
        until_rollover=$((until_rollover - 30))
    done
    sleep "$until_rollover"
fi
billing_day=$(date -u +%F)
happy=tel:72000000000001
crash=tel:72000000000002
racing=tel:72000000000005
canary=privacy-marker-72420727
run_financial_smoke

check_published_routes
check_carrier_profile mock
check_app service write
check_app platform-mock write
compose exec -T gateway sh -ec '
    wget -qO /dev/null http://127.0.0.1:8080/docs/
    page=$(wget -qO- http://127.0.0.1:8080/docs/scenarios/daily-charge/)
    asset=$(printf "%s" "$page" | tr "\042" "\n" | awk "/^\\/_next\\/.*\\.css$/ {print; exit}")
    test -n "$asset"
    wget -qO /dev/null "http://127.0.0.1:8080$asset"
'
for target in service platform-mock; do
    compose exec -T --user www-data "$target" php artisan db:seed --force
    compose exec -T --user www-data "$target" php artisan db:seed --force
done
compose down
wait "$cold_start_pid" || :
cold_start_pid=
compose up -d --no-build --pull never --wait
wait_published_health
check_published_routes
# Reuse the data volumes while switching the subscription processes to the operator profile.
export APP_ENV=production CARRIER_DRIVER=operator CARRIER_OPERATOR_BASE_URL=https://example.invalid/smoke
export CARRIER_OPERATOR_APPLICATION_ID=smoke-id CARRIER_OPERATOR_PASSWORD=smoke-placeholder
compose up -d --no-build --pull never --wait --no-deps --force-recreate service platform-mock worker scheduler
wait_published_health
compose exec -T platform-mock php -r '
foreach (["CARRIER_OPERATOR_PASSWORD", "CARRIER_OPERATOR_APPLICATION_ID", "CARRIER_OPERATOR_BASE_URL"] as $key) {
    if (getenv($key) !== false) { throw new RuntimeException("External settings reached mock."); }
}'
compose exec -T --user www-data service php artisan config:cache
check_carrier_profile operator
# Manual seeding from another shell must use the deployed profile and its cache.
seed_from_new_shell() (
    unset APP_ENV CARRIER_DRIVER CARRIER_ADAPTER CARRIER_OPERATOR_BASE_URL CARRIER_OPERATOR_APPLICATION_ID CARRIER_OPERATOR_PASSWORD
    make dev-seed app=service
)
compose stop service
if seed_from_new_shell > "$scratch/stopped-seed.log" 2>&1; then
    echo 'Manual seed reached the database while the operator application was stopped.' >&2
    exit 1
fi
compose start service
wait_published_health
seed_from_new_shell
check_carrier_profile operator
compose exec -T --user www-data service php artisan config:clear
export APP_ENV=local CARRIER_DRIVER=mock
unset CARRIER_OPERATOR_BASE_URL CARRIER_OPERATOR_APPLICATION_ID CARRIER_OPERATOR_PASSWORD
compose up -d --no-build --pull never --wait --no-deps --force-recreate service platform-mock worker scheduler
wait_published_health
check_carrier_profile mock
verify_financial_restart
check_app service read
check_app platform-mock read
if [ "${1:-}" = quality ]; then
    compose exec -T service php /apps/scripts/check-module-layout.php
    make dev-test dev-lint dev-docs-check
fi
printf '%s\n' 'HTTP flows, charge recovery, opt-out, privacy, storage isolation and restart persistence passed.'
