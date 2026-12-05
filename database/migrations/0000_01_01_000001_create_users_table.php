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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            
            // Connect user directly to a school. Nullable because Super Admins don't belong to a single school.
            $table->foreignId('school_id')->nullable()->constrained('schools')->onDelete('cascade');
            
            $table->string('name');
            $table->string('email');
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            
            // Define clean Envato-Standard user segregation (Using clean string type)
            $table->string('user_type')->default('school_admin');
            $table->enum('status', ['active', 'inactive'])->default('active');
            
            $table->rememberToken();
            $table->timestamps();

            // High Performance Optimization index rule:
            $table->unique(['school_id', 'email']);
        });

        // Breeze Default Token Tracking Tables
        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};