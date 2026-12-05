<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SystemSetting;

class SystemSettingsSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            [
                'key' => 'trial_period_days',
                'value' => '30',
                'description' => 'Default free trial window allocation period length for new institution nodes.'
            ],
            [
                'key' => 'registration_enabled',
                'value' => '1', // 1 = Enabled, 0 = Disabled
                'description' => 'Global registration flag switch allowing public workspace creation.'
            ],
            [
                'key' => 'maintenance_mode_free_tier',
                'value' => '0', // 1 = Maintenance active, 0 = Normal operations
                'description' => 'System-wide maintenance mode isolation toggle for all free tier tenants.'
            ]
        ];

        foreach ($settings as $setting) {
            SystemSetting::updateOrCreate(['key' => $setting['key']], $setting);
        }
    }
}