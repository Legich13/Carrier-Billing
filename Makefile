.DEFAULT_GOAL := help

.PHONY: help dev-plan-check dev-plan-check-all dev-plan-test
PLANNING_IMAGE := daily-pass-planning:local
PLANNING_RUN = docker run --rm --mount type=bind,source="$(CURDIR)",target=/workspace,readonly $(PLANNING_IMAGE)
phase ?= current

help:
	@printf '%s\n' 'docker compose up    Start Daily Pass and Fumadocs' 'make quality         Run repository checks' 'make pre-commit      Run checks in an isolated stack'

dev-plan-check:
	@test -n "$(plan)"
	docker build -q -t $(PLANNING_IMAGE) -f tools/planning/Dockerfile .
	$(PLANNING_RUN) "$(plan)" --phase="$(phase)" --root=/workspace

dev-plan-check-all:
	docker build -q -t $(PLANNING_IMAGE) -f tools/planning/Dockerfile .
	$(PLANNING_RUN) --all --protocol=plan_mode --phase=current --root=/workspace

.PHONY: dev-foundation-check
dev-foundation-check:
	@sh scripts/check-foundation

COMPOSE ?= docker compose
LARAVEL_APPS := service platform-mock
export app filter
APP_RUN = $(COMPOSE) run --rm --pull never --no-deps -T --user www-data

.PHONY: dev-test dev-lint dev-docs-check boost-mcp quality pre-commit install-hooks

dev-plan-test:
	docker build -q -t $(PLANNING_IMAGE) -f tools/planning/Dockerfile .
	docker run --rm --network none --read-only --tmpfs /tmp --entrypoint php $(PLANNING_IMAGE) -d zend.assertions=1 /tool/test.php

# Run a fresh image of the working copy against this project's isolated stores.
.PHONY: dev-php-build dev-test-filter dev-arch-check dev-seed
dev-php-build:
	@$(COMPOSE) build --quiet service

dev-test: dev-php-build
	@set -e; for target in $(LARAVEL_APPS); do $(APP_RUN) "$$target" composer test; done

dev-test-filter: dev-php-build
	@set -eu; target=$${app:-service}; case "$$target" in service|platform-mock) ;; *) echo 'Unknown app' >&2; exit 2;; esac; \
	test -n "$${filter:-}" || { echo 'Set filter=...' >&2; exit 2; }; \
	$(APP_RUN) "$$target" vendor/bin/pest --filter "$$filter"

dev-arch-check: dev-php-build
	@$(APP_RUN) service php /apps/scripts/check-module-layout.php
	@set -e; for target in $(LARAVEL_APPS); do $(APP_RUN) "$$target" vendor/bin/pest tests/Architecture; done

dev-seed:
	@set -eu; case "$${app:-}" in '') set -- $(LARAVEL_APPS);; service|platform-mock) set -- "$$app";; *) echo 'Unknown app' >&2; exit 2;; esac; \
	for target do $(COMPOSE) exec -T --user www-data "$$target" php artisan db:seed --force --no-interaction; done

dev-lint: dev-php-build
	@set -e; for target in $(LARAVEL_APPS); do $(APP_RUN) "$$target" composer lint; done

dev-docs-check: dev-php-build
	@set -e; for target in $(LARAVEL_APPS); do $(APP_RUN) "$$target" composer docs:check; done
	$(COMPOSE) run --build --rm --no-deps docs-check pnpm quality

.PHONY: dev-charge-daily dev-billing-audit
dev-charge-daily:
	@$(COMPOSE) exec -T --user www-data service php artisan daily-pass:charge

# Accept the identifier and UTC billing day as JSON on stdin.
dev-billing-audit:
	@$(COMPOSE) exec -T --user www-data service php artisan daily-pass:audit

export mock_code mock_subscriber mock_status mock_timestamp mock_message
MOCK_CLI = $(COMPOSE) exec -T --user www-data platform-mock php artisan
.PHONY: dev-mock-debit-code dev-mock-notify dev-mock-mo dev-mock-journal
dev-mock-debit-code:
	@$(MOCK_CLI) mock:debit-code "$${mock_code:?set mock_code}"

dev-mock-notify:
	@$(MOCK_CLI) mock:notify "$${mock_subscriber:?set mock_subscriber}" "$${mock_status:?set mock_status}" "$${mock_timestamp:?set mock_timestamp}"

dev-mock-mo:
	@$(MOCK_CLI) mock:mo "$${mock_subscriber:?set mock_subscriber}" "$${mock_message:?set mock_message}"

dev-mock-journal:
	@$(MOCK_CLI) mock:journal "$${mock_subscriber:?set mock_subscriber}"

boost-mcp:
	@case "$${app:-service}" in service|platform-mock) ;; *) printf '%s\n' 'Choose app=service or app=platform-mock' >&2; exit 2;; esac
	@$(COMPOSE) exec -T --user www-data "$${app:-service}" php artisan boost:mcp

quality: dev-plan-check-all dev-plan-test
	@sh infra/smoke.sh quality

pre-commit: dev-plan-check-all
	@sh infra/smoke.sh quality

install-hooks:
	git config core.hooksPath .githooks
