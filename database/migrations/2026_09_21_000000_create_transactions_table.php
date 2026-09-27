<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();

            // Our own unique transaction id, generated server-side before
            // we ever call PayWay. This is what ties every PayWay callback
            // back to a row we already created.
            $table->string('tran_id', 20)->unique();

            $table->string('name', 100);

            // PayWay's Purchase API has no native "account number" field.
            // We treat this account number as ours to own: it lives here,
            // keyed by tran_id, and a redacted copy also rides along in
            // custom_fields so it's visible in the PayWay merchant portal
            // for manual reconciliation. See README "Design decisions".
            $table->string('account_number', 32);

            $table->unsignedBigInteger('amount'); // KHR has no decimals
            $table->string('currency', 3)->default('KHR');

            $table->enum('status', ['pending', 'success', 'failed', 'cancelled'])
                ->default('pending');

            $table->string('payway_status_code', 10)->nullable();
            $table->string('apv', 20)->nullable();
            $table->string('bank_ref', 50)->nullable();
            $table->string('payment_type', 30)->nullable();

            // Full callback body, kept for audit/debugging. Never contains
            // the API key — that never appears in a callback payload.
            $table->json('raw_callback')->nullable();
            $table->timestamp('callback_received_at')->nullable();

            $table->string('failure_reason', 255)->nullable();

            $table->timestamps();

            $table->index(['status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
