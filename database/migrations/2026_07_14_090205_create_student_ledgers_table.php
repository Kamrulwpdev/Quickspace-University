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
        Schema::create('student_ledgers', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('student_id');
            $table->unsignedBigInteger('academic_period_id'); // Billable Semester/Term
            $table->string('transaction_type'); // debit (charge), credit (payment)
            $table->string('fee_category'); // tuition, admission, library, lab
            $table->decimal('amount', 10, 2);
            $table->date('transaction_date');
            $table->string('payment_method')->nullable(); // Cash, Bkash, Card, Bank Transfer
            $table->string('reference_no')->nullable(); // Receipt or Txn ID
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->foreign('student_id')->references('id')->on('students')->onDelete('cascade');
            $table->foreign('academic_period_id')->references('id')->on('academic_periods')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('student_ledgers');
    }
};
