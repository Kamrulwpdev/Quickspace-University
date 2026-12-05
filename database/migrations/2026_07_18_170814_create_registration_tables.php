<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // 1. Core Courses Table
        Schema::create('courses', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique(); // e.g., CSE-310
            $table->string('title');          // e.g., Web Engineering
            $table->integer('credits');        // e.g., 3
            $table->timestamps();
        });

        // 2. Self-referencing table for course prerequisites
        Schema::create('course_prerequisites', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained('courses')->onDelete('cascade');
            $table->foreignId('prerequisite_id')->constrained('courses')->onDelete('cascade');
        });

        // 3. Open sections available for the ongoing registration term
        Schema::create('sections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained()->onDelete('cascade');
            $table->string('section_name'); // e.g., Section A, Section B
            $table->string('day_one');     // e.g., Monday
            $table->string('day_two')->nullable(); // e.g., Wednesday
            $table->time('start_time');    // e.g., 09:00:00
            $table->time('end_time');      // e.g., 10:30:00
            $table->string('room');        // e.g., Lab Room 402
            $table->string('instructor');  // e.g., Dr. Masud Rahman
            $table->integer('capacity')->default(40);
            $table->integer('enrolled_count')->default(0);
            $table->timestamps();
        });

        // 4. Pivot table managing active draft/confirmed student registrations
        Schema::create('registrations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('section_id')->constrained()->onDelete('cascade');
            $table->enum('status', ['draft', 'confirmed'])->default('draft');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('registrations');
        Schema::dropIfExists('sections');
        Schema::dropIfExists('course_prerequisites');
        Schema::dropIfExists('courses');
    }
};