<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mock_subscriptions', function (Blueprint $table): void {
            $table->string('subscriber_id')->primary();
            $table->string('status')->nullable();
            $table->unsignedInteger('registration_requests')->default(0);
            $table->timestampsTz();
        });
        Schema::create('mock_debit_settings', function (Blueprint $table): void {
            $table->id();
            $table->string('name')->unique();
            $table->string('status_code', 5);
            $table->timestampsTz();
        });
        Schema::create('mock_debits', function (Blueprint $table): void {
            $table->id();
            $table->string('subscriber_id');
            $table->foreign('subscriber_id')->references('subscriber_id')->on('mock_subscriptions');
            $table->char('application_scope', 64);
            $table->string('external_trx_id');
            $table->decimal('amount', 16, 2);
            $table->string('status_code', 5);
            $table->uuid('reference_id')->nullable()->unique();
            $table->timestampsTz();
        });
        DB::statement("CREATE UNIQUE INDEX mock_debits_success_key ON mock_debits (application_scope, external_trx_id) WHERE status_code = 'S1000'");
        Schema::create('mock_sms', function (Blueprint $table): void {
            $table->id();
            $table->string('subscriber_id');
            $table->foreign('subscriber_id')->references('subscriber_id')->on('mock_subscriptions');
            $table->text('message');
            $table->timestampsTz();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mock_sms');
        Schema::dropIfExists('mock_debits');
        Schema::dropIfExists('mock_debit_settings');
        Schema::dropIfExists('mock_subscriptions');
    }
};
