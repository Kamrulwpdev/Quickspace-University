<?php

namespace App\Models; // If this namespace doesn't match your directory layout structure, use App\Observers;
namespace App\Observers;

use App\Models\School;

class SchoolObserver
{
    /**
     * Handle the School "created" event.
     * This runs automatically right after a new institution is saved to the database.
     */
    public function created(School $school): void
    {
        // Automation 1: Seed default configuration settings & subscription profile for the new tenant
        $this->initializeTenantSettings($school);

        // Automation 2: Dispatch background emails or webhooks if necessary
        $this->notifySchoolAdministrator($school);
    }

    /**
     * Set up default data structures or settings arrays for the school.
     */
        protected function initializeTenantSettings(School $school): void
    {
        // Fetch the dynamic configuration setting from the database, fallback to 30 if missing
        $trialDays = (int) \App\Models\SystemSetting::get('trial_period_days', 30);

        // Automatically attach a baseline free trial subscription log sequence block
        $school->subscription()->create([
            'tier' => 'free',
            'status' => 'active',
            'price' => 0.00,
            'starts_at' => now(),
            'ends_at' => now()->addDays($trialDays), // Look Ma, no hardcoding!
        ]);
        
        \Log::info("Infrastructure automation: Default free tier subscription (with {$trialDays}-day trial framework) initialized for workspace node ID: {$school->id}");
    }

    /**
     * Send credentials or a welcome initialization link to the administrator.
     */
    protected function notifySchoolAdministrator(School $school): void
    {
        // Example logic: Dispatching a mailer
        // Mail::to($school->admin_email)->send(new WorkspaceProvisionedMail($school));
        
        \Log::info("Infrastructure automation: Notification broadcast queued for target domain: {$school->domain}");
    }
    
}