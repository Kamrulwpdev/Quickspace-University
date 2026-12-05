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
    Schema::create('academic_programs', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('school_id')->index(); // Multi-tenant scoping
        $table->string('name'); // e.g., "B.Sc. in Computer Science"
        $table->string('code')->unique(); // e.g., "BSCS"
        $table->text('description')->nullable();
        $table->decimal('price', 10, 2)->default(0.00);
        $table->integer('total_credits')->default(120);
        $table->boolean('is_offered')->default(true); // Can toggle intake availability
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('academic_programs');
    }
};
