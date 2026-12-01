#!/bin/sh
set -eu

export PGHOST=postgres PGUSER=postgres PGDATABASE=postgres
PGPASSWORD=$(cat /run/daily-pass/postgres/password)
export PGPASSWORD

for app in service platform-mock; do
    env_file="/run/daily-pass/$app/application.env"
    role=$(sed -n 's/^DB_USERNAME=//p' "$env_file")
    role_password=$(sed -n 's/^DB_PASSWORD=//p' "$env_file")
    test -n "$role" && test -n "$role_password"
    export role_password
    psql -X -q -v ON_ERROR_STOP=1 -v role="$role" <<'SQL'
\getenv role_password role_password
SELECT format('CREATE ROLE %I LOGIN', :'role')
WHERE NOT EXISTS (SELECT FROM pg_roles WHERE rolname = :'role') \gexec
SELECT format('ALTER ROLE %I PASSWORD %L', :'role', :'role_password') \gexec
SQL
    unset role_password
    for database in "$role" "${role}_test"; do
        psql -X -q -v ON_ERROR_STOP=1 -v role="$role" -v db="$database" <<'SQL'
SELECT format('CREATE DATABASE %I OWNER %I', :'db', :'role')
WHERE NOT EXISTS (SELECT FROM pg_database WHERE datname = :'db') \gexec
SELECT format('REVOKE ALL ON DATABASE %I FROM PUBLIC', :'db') \gexec
SQL
    done
done
unset PGHOST PGUSER PGDATABASE PGPASSWORD
for app in service platform-mock; do
    php "/apps/$app/artisan" migrate --force --no-interaction
    php "/apps/$app/artisan" db:seed --force --no-interaction
done
