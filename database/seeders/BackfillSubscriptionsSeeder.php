<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\School;
use App\Models\Subscription;

class BackfillSubscriptionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Find schools that do not have a subscription entry yet
        $schoolsWithoutSubscription = School::doesntHave('subscription')->get();

        foreach ($schoolsWithoutSubscription as $school) {
            Subscription::create([
                'school_id' => $school->id,
                'tier' => 'free',
                'status' => 'active',
                'price' => 0.00,
                'starts_at' => now(),
                'ends_at' => now()->addDays(30),
            ]);
        }
    }
}