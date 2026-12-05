<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('gateway_name')->default('bkash'); // bkash, sslcommerz
            $table->string('payment_id')->unique(); // bKash paymentID
            $table->string('trx_id')->nullable()->unique(); // bKash Bank trxID
            $table->string('invoice_no'); // Your generated unique Txn ID
            $table->decimal('amount', 10, 2);
            $table->string('currency')->default('BDT');
            $table->string('status')->default('initiated'); // initiated, completed, failed
            $table->string('customer_wallet')->nullable(); // Customer mobile number
            $table->json('raw_response')->nullable(); // For tracking full debug payloads
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
