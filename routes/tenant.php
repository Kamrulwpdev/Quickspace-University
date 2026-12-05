<?php

use App\Http\Controllers\Admission\AdmissionPortalController;
use App\Http\Controllers\Admin\AdminPortalController;
use App\Http\Controllers\Student\StudentPortalController;
use App\Http\Middleware\MultiTenantRoleMiddleware;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Student\PaymentController;
use App\Http\Controllers\Student\RegistrationController;
use App\Http\Controllers\Admin\FinanceController;
Route::middleware(['auth'])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | Prospective Student / Applicant Portal Spaces (Done)
    |--------------------------------------------------------------------------
    |
    */
    Route::middleware([MultiTenantRoleMiddleware::class . ':applicant'])
        ->prefix('admissions/portal')
        ->name('admissions.portal.')
        ->group(function () {
            Route::get('/dashboard', [AdmissionPortalController::class, 'dashboard'])->name('dashboard');
            Route::get('/apply', [AdmissionPortalController::class, 'createApplication'])->name('apply');
            Route::post('/apply/store', [AdmissionPortalController::class, 'storeApplication'])->name('apply.store');
            Route::post('/documents/upload', [AdmissionPortalController::class, 'uploadDocument'])->name('documents.upload');
            Route::get('/status', [AdmissionPortalController::class, 'checkStatus'])->name('status');
        });

    /*
    |--------------------------------------------------------------------------
    | Campus Operations / Admin Portal Spaces (New)
    |--------------------------------------------------------------------------
    |
    */
    Route::middleware([MultiTenantRoleMiddleware::class . ':admin'])
        ->prefix('admin/portal')
        ->name('tenant.') // <-- Change 'admin.' back to 'tenant.'
        ->group(function () {
            
            // This is once again: tenant.dashboard
            Route::get('/dashboard', [AdminPortalController::class, 'dashboard'])->name('dashboard');
            
            // This becomes: tenant.admissions.index
            Route::get('/admissions-screening', [AdminPortalController::class, 'admissionsIndex'])->name('admissions.index');
            Route::post('/admissions-screening/{id}/evaluate', [AdminPortalController::class, 'evaluateApplication'])->name('admissions.evaluate');
        });

   /*
    |--------------------------------------------------------------------------
    | Student Portal Spaces
    |--------------------------------------------------------------------------
    |
    | All routes inside this group automatically inherit the 'student.' name prefix
    |
    */
    Route::middleware([MultiTenantRoleMiddleware::class . ':student'])
        ->prefix('student/portal')
        ->name('student.')
        ->group(function () {

            // Core Student Dashboard Profile Frame Overview
            Route::get('/dashboard', [StudentPortalController::class, 'dashboard'])->name('dashboard');

            // Academic Grade Book Logs Matrix
            Route::get('/gradebook', [StudentPortalController::class, 'gradesIndex'])->name('grades.index');
            Route::get('/schedule', [StudentPortalController::class, 'scheduleIndex'])->name('schedule');

            // Tuition & Ledger Workspace
            Route::get('/finance/ledger', [App\Http\Controllers\Student\LedgerController::class, 'index'])->name('ledger.index');
            Route::get('/finance/ledger/invoice/{id}', [App\Http\Controllers\Student\LedgerController::class, 'show'])->name('ledger.show');

            // Gateway Handlers
            Route::post('/finance/payment/initiate', [App\Http\Controllers\Student\PaymentController::class, 'initiate'])->name('payment.initiate');
            Route::match(['get', 'post'], '/finance/payment/callback', [App\Http\Controllers\Student\PaymentController::class, 'callback'])->name('payment.callback');

            // Dynamic Course Registration & Advising Portal 
            Route::get('/registration/advising', [RegistrationController::class, 'index'])->name('registration.index');
            Route::post('/registration/add-section', [RegistrationController::class, 'addSection'])->name('registration.add');
            Route::post('/registration/checkout', [RegistrationController::class, 'checkout'])->name('registration.checkout');

            // CLEANED UP SIMULATION ROUTE
            Route::post('/finance/ledger/invoice/{id}/pay-simulate', [\App\Http\Controllers\Student\PaymentController::class, 'simulatePayment'])
                ->name('invoice.pay.simulate');
    
        });
  });     