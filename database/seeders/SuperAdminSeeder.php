<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class SuperAdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. FORCE MySQL to convert the column to a flexible string right now,
        // bypassing any broken ENUM rules left behind by your migrations.
        DB::statement("ALTER TABLE users MODIFY COLUMN user_type VARCHAR(255) NOT NULL DEFAULT 'school_admin'");

        // 2. Force insert a fallback school record so ID 1 exists
        DB::table('schools')->insertOrIgnore([
            'id' => 1,
            'name' => 'Quickspace Default Academy',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 3. Create the Global Super Admin
        User::create([
            'name' => 'SaaS Global Admin',
            'email' => 'admin@quickspace.com',
            'password' => Hash::make('10203040'),
            'user_type' => 'super_admin',
            'school_id' => null, 
            'status' => 'active',
        ]);
        
        // 4. Create the School Admin
        User::create([
            'name' => 'Office Admin Control',
            'email' => 'admin@school.com',
            'password' => Hash::make('10101010'),
            'user_type' => 'school_admin', 
            'school_id' => 1,              
            'status' => 'active',
        ]);
    }
}