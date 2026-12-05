<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Alter the ENUM set to accept the 'applicant' role definition safely
        DB::statement("ALTER TABLE users MODIFY COLUMN user_type ENUM('super_admin', 'admin', 'student', 'teacher', 'applicant') NOT NULL DEFAULT 'applicant'");
    }

    public function down(): void
    {
        // Fallback rollback configuration
        DB::statement("ALTER TABLE users MODIFY COLUMN user_type ENUM('super_admin', 'admin', 'student', 'teacher') NOT NULL");
    }
};
