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
        Schema::create('admission_applications', function (Blueprint $table) {
            $table->id();
            // Connects cleanly to your central user account ecosystem
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); 
            $table->string('application_number')->unique(); // Format: APP-2026-XXXXXX
            
            // Academic Intake Parameters
            $table->string('intended_program'); 
            $table->string('academic_semester');
            
            // Personal Particular Metadata Fields
            $table->string('full_name');
            $table->string('phone_number');
            $table->date('date_of_birth');
            $table->text('permanent_address');
            
            // Document Safe Vault File Path References (Public root strategy)
            $table->string('academic_transcript_path')->nullable();
            $table->string('identity_proof_path')->nullable();
            $table->string('applicant_photo_path')->nullable();
            
            // Application Lifecycle Flow State
            $table->string('status')->default('draft'); // draft, submitted, under_review, approved, rejected
            $table->text('reviewer_remarks')->nullable(); 
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('admission_applications');
    }
};