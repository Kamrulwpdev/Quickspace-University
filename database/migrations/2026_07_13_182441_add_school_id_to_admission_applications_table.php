<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('admission_applications', function (Blueprint $blueprint) {
            // Adjust the data type (e.g., unsignedBigInteger or foreignId) to match your users/schools table
            $blueprint->unsignedBigInteger('school_id')->nullable()->after('user_id');
        });
    }

    public function down(): void
    {
        Schema::table('admission_applications', function (Blueprint $blueprint) {
            $blueprint->dropColumn('school_id');
        });
    }
};