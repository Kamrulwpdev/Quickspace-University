<?php

use App\Http\Controllers\SuperAdmin\SchoolController;
use App\Http\Controllers\SuperAdmin\FinanceController;
use App\Http\Middleware\MultiTenantRoleMiddleware;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', MultiTenantRoleMiddleware::class . ':super_admin'])
    ->prefix('superadmin')
    ->name('superadmin.')
    ->group(function () {

        // Dashboard layout handled by SchoolController matrix
        Route::get('/dashboard', [SchoolController::class, 'index'])->name('dashboard');
        
        // Core Tenant Infrastructure Actions (CRUD)
        Route::get('/schools', [SchoolController::class, 'schoolsIndex'])->name('schools.index');
        Route::post('/schools', [SchoolController::class, 'store'])->name('schools.store');
        Route::put('/schools/{id}', [SchoolController::class, 'update'])->name('schools.update');
        Route::delete('/schools/{id}', [SchoolController::class, 'destroy'])->name('schools.destroy');
        Route::patch('/schools/{school}/toggle-status', [SchoolController::class, 'toggleStatus'])->name('schools.toggle-status');

        // Audit Trails Log Matrix
        Route::get('/system-logs', [SchoolController::class, 'systemLogs'])->name('system_logs');

        // Subscriptions Matrices & Dynamic Plan Actions
        Route::get('/subscriptions', [SchoolController::class, 'subscriptionsIndex'])->name('subscriptions');
        Route::put('/subscriptions/{id}/change-tier', [SchoolController::class, 'changeSubscriptionTier'])->name('subscriptions.change_tier');

        // Global SaaS Variables Panel
        Route::get('/configuration', [SchoolController::class, 'configurationIndex'])->name('configuration');
        Route::post('/configuration/update', [SchoolController::class, 'configurationUpdate'])->name('configuration.update');

        // Global Finance & Revenue Dashboards
        Route::get('/finance', [FinanceController::class, 'index'])->name('finance');

        // Admin Profile Interface
        Route::get('/profile', [SchoolController::class, 'profileIndex'])->name('profile');
        Route::put('/profile/update', [SchoolController::class, 'profileUpdate'])->name('profile.update');

        // Clear Notification Trait Actions
        Route::get('/notifications/clear', function () {
            auth()->user()->unreadNotifications->markAsRead();
            return back()->with('success', 'Alert index updated successfully.');
        })->name('notifications.clear');
    });