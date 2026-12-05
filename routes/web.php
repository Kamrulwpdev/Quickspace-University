<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Frontend\MainWebsiteController;
use App\Http\Controllers\Admission\AdmissionPortalController;
use App\Http\Controllers\Admin\AdminPortalController;
use App\Http\Controllers\Admin\AcademicManagementController;
use App\Http\Controllers\Admin\StudentRegistryController;
use App\Http\Controllers\Admin\FacultyManagementController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Response;
use App\Http\Controllers\Admin\FinanceController;

// 1. Load structural tenant isolation route files
require __DIR__.'/superadmin.php';
require __DIR__.'/tenant.php';

// 2. University Public Front-End Website (CMS / Information Pages)
Route::name('public.')->group(function () {
    Route::get('/about-us', [MainWebsiteController::class, 'about'])->name('about');
    Route::get('/programs', [MainWebsiteController::class, 'programs'])->name('programs');
    Route::get('/programs/{slug}', [MainWebsiteController::class, 'programDetail'])->name('programs.detail');
    Route::get('/contact', [MainWebsiteController::class, 'contact'])->name('contact');
});

/**
 * Catch Laravel Breeze Default Redirects
 * This prevents the 404 when signing in by safely catching '/dashboard' 
 * and routing the user to their actual role-based portal.
 */
Route::get('/dashboard', function () {
    return redirect('/');
})->middleware(['auth']);

// 3. Landing page interception logic (FIXED: Supports school_admin)
Route::get('/', function () {
    if (Auth::check()) {
        $user = Auth::user();
        
        if ($user->user_type === 'super_admin') {
            return redirect()->route('superadmin.dashboard');
        }
        
        // Let both standard admins and school admins go to the admin dashboard hub
        if ($user->user_type === 'admin' || $user->user_type === 'school_admin') {
            return redirect()->route('admin.dashboard');
        }
        
        if ($user->user_type === 'student') {
            return redirect()->route('student.dashboard');
        }
        
        if ($user->user_type === 'applicant') {
            return redirect()->route('admissions.portal.dashboard');
        }

    }
    // This renders your main public university front-end view
    return app(MainWebsiteController::class)->index(); 
});


// 4. Secured Administrative Infrastructure & Operations Suite
// 4. Secured Administrative Infrastructure & Operations Suite
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {

    // --- Core Admin Dashboards & Screeners ---
    Route::get('/dashboard', [AdminPortalController::class, 'dashboard'])->name('dashboard');
    Route::get('/portal/admissions-screening', [AdminPortalController::class, 'admissionsIndex'])->name('admissions.index');
    Route::get('/portal/admissions/{id}', [AdminPortalController::class, 'admissionsShow'])->name('admissions.show');
    Route::post('/portal/admissions/{id}/evaluate', [AdminPortalController::class, 'evaluateApplication'])->name('admissions.evaluate');
    Route::post('/admissions/{id}/admit', [AdminPortalController::class, 'admit'])->name('admissions.admit');

    // --- Academic Programs & Enrollment Terms ---
    Route::get('/academics/programs', [AcademicManagementController::class, 'programsIndex'])->name('academics.programs.index');
    Route::post('/academics/programs', [AcademicManagementController::class, 'storeProgram'])->name('academics.programs.store');
    Route::put('/academics/programs/{id}', [AcademicManagementController::class, 'updateProgram'])->name('academics.programs.update');
    Route::delete('/academics/programs/{id}', [AcademicManagementController::class, 'destroyProgram'])->name('academics.programs.destroy');

    Route::get('/academics/terms', [AcademicManagementController::class, 'periodsIndex'])->name('academics.periods.index');
    Route::post('/academics/terms', [AcademicManagementController::class, 'storePeriod'])->name('academics.periods.store');
    Route::put('/academics/terms/{id}', [AcademicManagementController::class, 'updatePeriod'])->name('academics.periods.update');
    Route::delete('/academics/terms/{id}', [AcademicManagementController::class, 'destroyPeriod'])->name('academics.periods.destroy');

    // --- Student Registry & Roster Management ---
    Route::prefix('students')->name('students.')->group(function () {
        // Roster Records
        Route::get('/', [StudentRegistryController::class, 'index'])->name('index');
        Route::post('/', [StudentRegistryController::class, 'store'])->name('store');
        
        // Direct Profiles
        Route::get('/{id}', [StudentRegistryController::class, 'show'])->name('show');
        Route::put('/{id}', [StudentRegistryController::class, 'update'])->name('update');
        
        // Ledgers, Billings & Printable Vouchers
        Route::get('/ledger/balances', [StudentRegistryController::class, 'financialIndex'])->name('financials');
        Route::post('/ledger/transaction', [StudentRegistryController::class, 'storeTransaction'])->name('transactions.store');
        Route::get('/ledger/transaction/{id}/receipt', [StudentRegistryController::class, 'printReceipt'])->name('transactions.receipt');

        // FIXED & MERGED HERE: Online Payments Sub-Route (Inherits admin.students. prefix flawlessly)
        Route::get('/ledger/online-payments', [FinanceController::class, 'onlinePayments'])->name('online_payments');
    });

    // Faculty Roster Management Nodes
    Route::get('faculty-roster', [FacultyManagementController::class, 'index'])->name('faculty.index');
    Route::post('faculty-roster', [FacultyManagementController::class, 'store'])->name('faculty.store');
    Route::put('faculty-roster/{id}', [FacultyManagementController::class, 'update'])->name('faculty.update');

    // Faculty Course Assignments Routes
    Route::prefix('faculty-assignments')->name('faculty.assignments.')->group(function () {
        Route::get('/', [FacultyManagementController::class, 'assignmentsIndex'])->name('index');
        Route::post('/store', [FacultyManagementController::class, 'storeAssignment'])->name('store');
        Route::delete('/{id}', [FacultyManagementController::class, 'destroyAssignment'])->name('destroy');
    });

    // Ledger Interface
    Route::get('ledger/balances', [FinanceController::class, 'index'])->name('transactions.index');

    Route::get('/portal/admissions/{id}', [AdminPortalController::class, 'admissionsShow'])->name('admissions.show');
    

}); // <-- The administrative suite safely closes here!

Route::get('/admin/students/invoice/{id}', [FinanceController::class, 'showInvoice'])->name('admin.invoices.show');
// 5. Admission Portal Landing Page (Accessible to everyone)
Route::get('/admissions', [AdmissionPortalController::class, 'index'])
    ->name('admissions.index');

// Admission Portal Authentication Pathways (Strictly for Guest Applicants)
Route::prefix('admissions')->name('admissions.')->middleware('guest')->group(function () {
    Route::get('/register', [AdmissionPortalController::class, 'showRegister'])->name('register');
    Route::post('/register', [AdmissionPortalController::class, 'register'])->name('register.submit');
    Route::get('/login', [AdmissionPortalController::class, 'showLogin'])->name('login');
    Route::post('/login', [AdmissionPortalController::class, 'login'])->name('login.submit');
});


// 6. User Profile Routes (Shared across spaces securely)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// 7. Student Admission Portal Core Engine Pipeline Actions
Route::middleware(['auth'])->prefix('admissions/portal')->name('admissions.portal.')->group(function () {
    // Profile Management Navigation Matrix
    Route::get('/profile', [AdmissionPortalController::class, 'showProfile'])->name('profile');
    Route::post('/profile/update', [AdmissionPortalController::class, 'updateProfile'])->name('profile.update');

    // Application Modification Path
    Route::get('/apply/edit', [AdmissionPortalController::class, 'editApplication'])->name('apply.edit');
});

// Temporary development helper for quick manual browser logout testing
Route::get('/logout', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect('/login');
});

// 8. Load standard Laravel Breeze Auth routes
require __DIR__.'/auth.php';