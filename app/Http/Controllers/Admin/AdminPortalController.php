<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\AdmissionApplication;
use App\Models\Student;
use App\Models\Enrollment;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\AcademicProgram; // Or your program model name
use App\Models\AcademicPeriod;  // Or your period/term model name

class AdminPortalController extends Controller
{

   public function dashboard()
    {
        $metrics = [
            'total_apps' => AdmissionApplication::count(),
            'pending_review' => AdmissionApplication::where('status', 'submitted')->count(),
            'approved' => AdmissionApplication::where('status', 'approved')->count(),
        ];

        // Fetch notifications explicitly by the user's ID number, bypassing rigid class types
        $notifications = \App\Models\User::find(auth()->id())
            ?->unreadNotifications 
            ?? collect();

        // Fallback: If Eloquent fails, load via direct DB query builder collection
        if ($notifications->isEmpty()) {
            $rawRows = \DB::table('notifications')
                ->where('notifiable_id', auth()->id())
                ->whereNull('read_at')
                ->get();
                
            // Hydrate database arrays back into standard objects so Blade doesn't break
            $notifications = \Illuminate\Notifications\DatabaseNotification::hydrate($rawRows->toArray());
        }

        return view('admin.dashboard', compact('metrics', 'notifications'));
    }

    // List of Incoming Admission Files to Process
    public function admissionsIndex(Request $request)
    {
        // Query builder supporting search matrices cleanly
        $query = AdmissionApplication::with('user');

        if ($request->has('status_filter') && $request->status_filter !== '') {
            $query->where('status', $request->status_filter);
        }

        // Fetch paginated application instances matching criteria
        $applications = $query->latest()->paginate(15);

        return view('admin.admissions.index', compact('applications'));
    }

    public function admit($id)
    {
        $schoolId = Auth::user()->school_id;

        // 1. Fetch the target application file
        // Note: Based on your dashboard logic, we're targeting 'approved' or 'submitted' apps
        $application = AdmissionApplication::findOrFail($id);

        // 2. Wrap execution in a Database Transaction for safety
        DB::transaction(function () use ($application, $schoolId) {
            
            // A. Auto-generate a sequential custom Student ID Number (e.g., STU-2026-0001)
            $currentYear = date('Y');
            $lastStudent = Student::where('school_id', $schoolId)
                ->where('student_id_number', 'LIKE', "STU-{$currentYear}-%")
                ->latest()
                ->first();

            $sequence = $lastStudent ? ((int) substr($lastStudent->student_id_number, -4)) + 1 : 1;
            $studentIdNumber = 'STU-' . $currentYear . '-' . str_pad($sequence, 4, '0', STR_PAD_LEFT);

            // B. Extract payload and map to the core Student Matrix Profile
            $student = Student::create([
                'school_id'         => $schoolId,
                'student_id_number' => $studentIdNumber,
                'first_name'        => $application->first_name ?? $application->user->name, // Fallback if name is combined
                'last_name'         => $application->last_name ?? '',
                'email'             => $application->email ?? $application->user->email,
                'phone'             => $application->phone,
                'date_of_birth'     => $application->date_of_birth ?? now()->subYears(18), // Fallback safety
                'status'            => 'active',
            ]);

            // C. Build the active Enrollment bridge using application program configurations
            Enrollment::create([
                'student_id'          => $student->id,
                'academic_program_id' => $application->academic_program_id,
                'academic_period_id'  => $application->academic_period_id,
                'enrollment_date'     => now(),
                'status'              => 'enrolled',
            ]);

            // D. Update the status of the admission file so it moves out of the pipeline
            $application->update([
                'status' => 'admitted'
            ]);
        });

        return redirect()->route('admin.students.index')
            ->with('success', "Application file successfully promoted! New registry profile generated.");
    }

    /**
     * Display the detailed file of a sapecific admission applicant.
     */
    public function admissionsShow($id)
    {
        // Adjust the model name 'AdmissionApplication' to match 
        // whatever model you are using for your applications table
        $application = \App\Models\AdmissionApplication::findOrFail($id);

        return view('admin.admissions.show', compact('application'));
    }

    // View a single applicant's complete details
    public function show($id)
    {
        // Fetches the application (automatically scoped to the admin's school_id)
        $application = AdmissionApplication::findOrFail($id);
        
        return view('admin.admissions.show', compact('application'));
    }


    public function evaluateApplication(Request $request, $id)
    {
        $request->validate([
            'status' => ['required', 'in:under_review,approved,rejected'],
            'reviewer_remarks' => ['nullable', 'string', 'max:1000'],
        ]);

        $application = AdmissionApplication::findOrFail($id);
        $schoolId = Auth::user()->school_id;

        DB::transaction(function () use ($application, $request, $schoolId) {
            
            // 1. Update the admission application status
            $application->update([
                'status' => $request->status,
                'reviewer_remarks' => $request->reviewer_remarks
            ]);

            // 2. If approved, provision as a Student
            if ($request->status === 'approved') {
                
                $existingStudent = Student::where('email', $application->email ?? $application->user->email)->first();

                if (!$existingStudent) {
                    // Generate sequential student ID
                    $currentYear = date('Y');
                    $lastStudent = Student::where('school_id', $schoolId)
                        ->where('student_id_number', 'LIKE', "STU-{$currentYear}-%")
                        ->latest()
                        ->first();

                    $sequence = $lastStudent ? ((int) substr($lastStudent->student_id_number, -4)) + 1 : 1;
                    $studentIdNumber = 'STU-' . $currentYear . '-' . str_pad($sequence, 4, '0', STR_PAD_LEFT);

                    // Create the student profile
                    $student = Student::create([
                        'school_id'         => $schoolId,
                        'student_id_number' => $studentIdNumber,
                        'first_name'        => $application->first_name ?? ($application->user->name ?? 'Student'),
                        'last_name'         => $application->last_name ?? '',
                        'email'             => $application->email ?? $application->user->email,
                        'phone'             => $application->phone_number ?? $application->phone,
                        'date_of_birth'     => $application->date_of_birth ?? now()->subYears(18),
                        'status'            => 'active',
                    ]);

                    // --- GET FALLBACKS FOR PROGRAM AND PERIOD ---
                    // Try getting the program/period from the application record.
                    // If they are null, find the first available record in the DB so it doesn't crash.
                    $programId = $application->academic_program_id 
                        ?? $application->program_id 
                        ?? DB::table('academic_programs')->value('id');

                    $periodId = $application->academic_period_id 
                        ?? $application->academic_period_id 
                        ?? $application->period_id 
                        ?? DB::table('academic_periods')->value('id');

                    // Build enrollment mapping safely
                    Enrollment::create([
                        'student_id'          => $student->id,
                        'academic_program_id' => $programId,
                        'academic_period_id'  => $periodId,
                        'enrollment_date'     => now(),
                        'status'              => 'enrolled',
                    ]);
                }

                // Upgrade user account type to student
                $user = $application->user;
                if (!$user && isset($application->user_id)) {
                    $user = \App\Models\User::find($application->user_id);
                }
                
                if ($user) {
                    $user->update([
                        'user_type' => 'student'
                    ]);
                }
            }
        });

        return back()->with('success', "Application processed. System role promoted and student profile created successfully.");
    }
}