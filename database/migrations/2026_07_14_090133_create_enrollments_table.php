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
        Schema::create('enrollments', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('student_id');
        $table->unsignedBigInteger('academic_program_id');
        $table->unsignedBigInteger('academic_period_id'); // Active Intake Term
        $table->date('enrollment_date');
        $table->string('status')->default('enrolled'); // enrolled, completed, dropped
        $table->timestamps();

        $table->foreign('student_id')->references('id')->on('students')->onDelete('cascade');
        $table->foreign('academic_program_id')->references('id')->on('academic_programs')->onDelete('cascade');
        $table->foreign('academic_period_id')->references('id')->on('academic_periods')->onDelete('cascade');
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('enrollments');
    }
};
