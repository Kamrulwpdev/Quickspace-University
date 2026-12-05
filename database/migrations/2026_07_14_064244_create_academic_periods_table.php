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
    Schema::create('academic_periods', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('school_id')->index(); // Multi-tenant scoping
        $table->string('name'); // e.g., "Spring 2027", "Fall 2027"
        $table->date('start_date')->nullable();
        $table->date('end_date')->nullable();
        $table->boolean('is_active')->default(false); // Only one semester can be active for intake at a time
        $table->timestamps();

        // Foreign key setup assuming a 'schools' table exists
        // $table->foreign('school_id')->references('id')->on('schools')->onDelete('cascade');
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('academic_periods');
    }
};
