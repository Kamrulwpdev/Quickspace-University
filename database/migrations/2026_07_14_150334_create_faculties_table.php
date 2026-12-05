<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('faculties', function (Blueprint $table) {
            $table->id();
            // Multi-tenant isolation constraint
            $table->unsignedBigInteger('school_id')->index(); 
            // Authentication gateway linkage
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            
            // Core Profile Properties
            $table->string('faculty_id_number')->unique(); // E.g., FAC-2026-0001
            $table->string('designation'); // Professor, Lecturer, Dean
            $table->string('department');  // Computer Science, Electrical Engineering
            $table->string('phone_number')->nullable();
            $table->enum('status', ['active', 'suspended', 'on_leave'])->default('active')->index();
            $table->date('joining_date')->nullable();
            $table->timestamps();

            // Set up tenant foreign key if your database schema uses explicit constraints
            // $table->foreign('school_id')->references('id')->on('schools')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('faculties');
    }
};