<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('subscribers', function (Blueprint $t): void {
            $t->id();
            $t->string('address');
            $t->string('account_scope', 64)->nullable();
            $t->string('profile', 16);
            $t->unique(['address', 'profile']);
            $t->string('status', 16)->default('INACTIVE');
            $t->boolean('is_demo')->default(false);
            $t->boolean('stop_requested')->default(false);
            $t->boolean('stop_confirmed')->default(false);
            $t->timestampTz('opt_in_started_at', 6)->nullable();
            $t->boolean('opt_in_pending')->default(false);
            $t->unsignedInteger('epoch')->default(0);
            $t->timestampTz('last_event_at', 6)->nullable();
            $t->string('last_event_status', 20)->nullable();
            $t->timestampsTz();
        });
        Schema::create('subscription_notifications', function (Blueprint $t): void {
            $t->id();
            $t->foreignId('subscriber_id')->constrained();
            $t->string('fingerprint', 64)->unique();
            $t->string('status', 20);
            $t->timestampTz('event_at', 6);
            $t->timestampsTz();
        });
        Schema::create('daily_debits', function (Blueprint $t): void {
            $t->id();
            $t->foreignId('subscriber_id')->constrained();
            $t->date('billing_day');
            $t->uuid('external_trx_id')->unique();
            $t->unique(['subscriber_id', 'billing_day']);
            $t->unsignedInteger('epoch');
            $t->decimal('amount', 12, 2);
            $t->string('address');
            $t->string('currency', 3);
            $t->string('state', 20);
            $t->unsignedInteger('attempt_count')->default(0);
            $t->boolean('unknown_replayed')->default(false);
            $t->timestampTz('next_at')->nullable();
            $t->string('reference_id')->nullable();
            $t->timestampsTz();
        });
        Schema::create('debit_attempts', function (Blueprint $t): void {
            $t->id();
            $t->foreignId('daily_debit_id')->constrained();
            $t->unsignedInteger('sequence');
            $t->unique(['daily_debit_id', 'sequence']);
            $t->uuid('external_trx_id');
            $t->string('status_code', 24)->nullable();
            $t->string('reference_id')->nullable();
            $t->timestampTz('sent_at');
            $t->timestampsTz();
        });
        Schema::create('sms_intents', function (Blueprint $t): void {
            $t->id();
            $t->foreignId('subscriber_id')->constrained();
            $t->string('profile', 16);
            $t->string('event_key')->unique();
            $t->string('message');
            $t->string('state', 16)->default('pending');
            $t->timestampTz('claimed_at')->nullable();
            $t->timestampsTz();
        });
    }

    public function down(): void
    {
        foreach (['sms_intents', 'debit_attempts', 'daily_debits', 'subscription_notifications', 'subscribers'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
