<?php

namespace App\Http\Controllers\Admission;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Illuminate\Support\Str;

class AdmissionPortalController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | GUEST ACCESSIBLE INTERACTION METHODS
    |--------------------------------------------------------------------------
    |
    */

    // Admission Instructions / Main Matrix Portal Page Landing
    public function index()
    {
        // return view('admissions.index');
        return redirect()->route('admissions.register');
    }

    // Render Registration Form Interface
    public function showRegister()
    {
        return view('admissions.register');
    }

    // Process Guest Registration into Applicant Node Space
    public function register(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'confirmed', 'min:8'],
        ]);

        // --- Multi-Tenant Context Resolution ---
        // Dynamically locate current school ID from session, tenant helpers, or fallback to 1 for local development
        $schoolId = null;
        
        if (function_exists('tenant') && tenant('id')) {
            $schoolId = tenant('id');
        } elseif (session()->has('school_id')) {
            $schoolId = session('school_id');
        } else {
            // Default structural fallback to primary school node
            $schoolId = 1; 
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'user_type' => 'applicant', // Map straight to your multi-role matrix gateway
            'school_id' => $schoolId,   // Bind user instance to current tenant container immediately
        ]);

        Auth::login($user);

        return redirect()->route('admissions.portal.dashboard')
            ->with('success', 'Applicant workspace initialized successfully.');
    }

    // Render Login Interface
    public function showLogin()
    {
        return view('admissions.login');
    }

    // Authenticate Applicant Gateway
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            if (Auth::user()->user_type === 'applicant') {
                return redirect()->route('admissions.portal.dashboard');
            }

            // Fallback if an admin tries to sign in here
            return redirect('/');
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our structural records.',
        ])->onlyInput('email');
    }

    /*
    |--------------------------------------------------------------------------
    | AUTHENTICATED APPLICANT CONTROL MATRIX (OPTION A: Tenant Space Protected)
    |--------------------------------------------------------------------------
    |
    */

    // Main Applicant Hub Dashboard Node Overview
    public function dashboard()
    {
        $user = Auth::user();

        // 1. If the user has been promoted to a student, redirect them to the student dashboard!
        if ($user && $user->user_type === 'student') {
            return redirect()->route('student.dashboard')
                ->with('success', 'Your admission application has been approved! Welcome to your Student Portal.');
        }

        // 2. Fallback check: If they are neither an applicant nor a student, log them out
        if ($user && $user->user_type !== 'applicant') {
            Auth::logout();
            request()->session()->invalidate();
            request()->session()->regenerateToken();
            return redirect()->route('admissions.login')
                ->with('info', 'Your account state has changed. Please log in again.');
        }

        // Fetch application reference linked to authenticated user profile instance
        $application = $user->application ?? null; 
        
        return view('admissions.portal.dashboard', compact('application'));
    }

// Render Interactive Step-by-Step Intake Form
    public function createApplication()
    {
        $user = Auth::user();
        if ($user->application && $user->application->status !== 'draft') {
            return redirect()->route('admissions.portal.status')
                ->with('info', 'Active application instance lifecycle locked under structural review.');
        }

        // Pass application down to the view so existing drafts populate correctly
        $application = $user->application;

        // Fetch all academic programs from the database (bypassing the missing 'status' column issue)
        $programs = \App\Models\AcademicProgram::all();

        return view('admissions.portal.apply', compact('user', 'application', 'programs'));
    }

    // Persist/Store Application Entry Record Pipeline
    public function storeApplication(Request $request)
    {
        // Validation rules matching your application schema
        $validated = $request->validate([
            'intended_program' => ['required', 'string'],
            'academic_semester' => ['required', 'string'],
            'full_name'        => ['required', 'string', 'max:255'],
            'phone_number'     => ['required', 'string'],
            'date_of_birth'    => ['required', 'date'],
            'permanent_address'=> ['required', 'string'],
        ]);

        $user = Auth::user();

        // Capture tenant identity context securely
        $tenantData = [];
        if (isset($user->school_id)) {
            $tenantData['school_id'] = $user->school_id;
        } elseif (isset($user->tenant_id)) {
            $tenantData['school_id'] = $user->tenant_id;
        } elseif (function_exists('tenant') && tenant('id')) {
            $tenantData['school_id'] = tenant('id');
        }

        // Dynamic State Tracker: Check if user already has an active form matrix row
        $application = $user->application()->updateOrCreate(
            ['user_id' => $user->id],
            array_merge($validated, $tenantData, [
                'application_number' => $user->application->application_number ?? 'APP-' . date('Y') . '-' . strtoupper(Str::random(6)),
                'status' => $request->has('submit_final') ? 'submitted' : 'draft'
            ])
        );

        $message = $application->status === 'submitted' 
            ? 'Application pipeline finalized and locked for structural vetting.' 
            : 'Application state metadata saved successfully as draft.';

        return redirect()->route('admissions.portal.dashboard')->with('success', $message);
    }

    // Secure Document Vault Async/Sync Media File Target Controller
    public function uploadDocument(Request $request)
    {
        $request->validate([
            'document_type' => ['required', 'in:transcript,identity,photo'],
            'file'          => ['required', 'file', 'mimes:pdf,jpeg,png,jpg', 'max:5120'], // Max 5MB protection bounds
        ]);

        $user = Auth::user();
        
        // Bypassing global scopes ensures we can find and update the record even if status is 'submitted'
        $application = \App\Models\AdmissionApplication::withoutGlobalScopes()
            ->where('user_id', $user->id)
            ->first();

        // If no application exists yet, safely create a minimalist base draft row
        if (!$application) {
            $tenantData = [];
            if (isset($user->school_id)) {
                $tenantData['school_id'] = $user->school_id;
            } elseif (isset($user->tenant_id)) {
                $tenantData['school_id'] = $user->tenant_id;
            } elseif (function_exists('tenant') && tenant('id')) {
                $tenantData['school_id'] = tenant('id');
            }

            $application = \App\Models\AdmissionApplication::forceCreate(array_merge([
                'user_id'            => $user->id,
                'application_number' => 'APP-' . date('Y') . '-' . strtoupper(Str::random(6)),
                'status'             => 'draft',
                'full_name'          => $user->name,
                'academic_semester'  => 'Fall 2026'
            ], $tenantData));
        }

        if ($request->hasFile('file')) {
            // Store directly inside local public upload space
            $filename = time() . '_' . Str::slug($user->name) . '_' . $request->document_type . '.' . $request->file('file')->getClientOriginalExtension();
            $request->file('file')->move(public_path('uploads/admissions/documents'), $filename);
            
            $dbPath = 'uploads/admissions/documents/' . $filename;

            // Determine column mapping
            $column = match($request->document_type) {
                'transcript' => 'academic_transcript_path',
                'identity'   => 'identity_proof_path',
                'photo'      => 'applicant_photo_path',
            };

            // Perform a direct database update to completely bypass any multi-tenant write restrictions on 'submitted' rows
            \DB::table('admission_applications')
                ->where('id', $application->id)
                ->update([$column => $dbPath]);

            return response()->json(['success' => true, 'path' => asset($dbPath)]);
        }

        return response()->json(['error' => 'File payload parsing sequence exception.'], 400);
    }

    // Real-Time Processing Status Tracking Interface
    public function checkStatus()
    {
        $application = Auth::user()->application;
        if (!$application) {
            return redirect()->route('admissions.portal.apply');
        }

        return view('admissions.portal.status', compact('application'));
    }

    // Render the Applicant Profile Management View
    public function showProfile()
    {
        $user = Auth::user();
        $application = $user->application;

        return view('admissions.portal.profile', compact('user', 'application'));
    }

    // Process Profile Information Updates (Name, Password, etc.)
    public function updateProfile(Request $request)
    {
        $user = Auth::user();
        
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'password' => ['nullable', 'confirmed', 'min:8'],
        ]);

        $user->name = $request->name;
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }
        $user->save();

        return back()->with('success', 'Profile identity metrics updated successfully.');
    }

// Render Form Edit View by reusing the main apply template
    public function editApplication()
    {
        $user = Auth::user();
        
        $application = \App\Models\AdmissionApplication::withoutGlobalScopes()
            ->where('user_id', $user->id)
            ->first();

        if (!$application) {
            return redirect()->route('admissions.portal.apply');
        }

        // Fetch all academic programs from the database here too
        $programs = \App\Models\AcademicProgram::all();

        // Reuse the apply blade directly with programs list
        return view('admissions.portal.apply', compact('user', 'application', 'programs'));
    }
}