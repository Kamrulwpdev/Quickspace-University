<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('student_registrations', function (Blueprint $table) {
            $table->id();
            // Connects to the logged-in student user account
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            // Connects directly to your Admin Course Assignments matrix row
            $table->foreignId('course_assignment_id')->constrained('course_assignments')->onDelete('cascade');
            $table->string('status')->default('draft'); // draft, confirmed
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_registrations');
    }
};