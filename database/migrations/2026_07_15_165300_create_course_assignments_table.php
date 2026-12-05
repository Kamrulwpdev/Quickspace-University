<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('course_assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('faculty_id')->constrained('faculties')->onDelete('cascade');
            $table->foreignId('program_id')->constrained('academic_programs')->onDelete('cascade'); // or course_id if you have courses
            $table->foreignId('academic_period_id')->constrained('academic_periods')->onDelete('cascade'); // enrollment term
            $table->string('section_name')->nullable(); // e.g., "Section A"
            $table->string('schedule_time')->nullable(); // e.g., "Mon/Wed 10:00 AM - 11:30 AM"
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('course_assignments');
    }
};