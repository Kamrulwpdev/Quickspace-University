<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\School;
use App\Observers\SchoolObserver;
use Illuminate\Database\Eloquent\Relations\Relation;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Register the School Observer
        School::observe(SchoolObserver::class);

        // Map the polymorphic namespaces for notifications
        Relation::morphMap([
            'App\User' => \App\Models\User::class,
            'App\Models\User' => \App\Models\User::class,
        ]);
    }
}