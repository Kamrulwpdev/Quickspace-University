<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Faculty;
use App\Models\User;
use App\Models\AcademicProgram;
use App\Models\AcademicPeriod;
use App\Models\CourseAssignment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class FacultyManagementController extends Controller
{
    /**
     * Display a multi-tenant scoped collection listing of the faculty members.
     */
    public function index()
    {
        // Enforce active tenant tracking injection bounds
        $schoolId = session('school_id') ?? 1;

        $faculties = Faculty::with('user')
            ->where('school_id', $schoolId)
            ->latest()
            ->paginate(15);

        return view('admin.faculty.index', compact('faculties'));
    }

    /**
     * Store a newly created faculty node in both User and Faculty matrix tables.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'designation' => ['required', 'string', 'max:255'],
            'department' => ['required', 'string', 'max:255'],
            'phone_number' => ['nullable', 'string', 'max:50'],
            'joining_date' => ['required', 'date'],
        ]);

        $schoolId = session('school_id') ?? 1;

        DB::transaction(function () use ($request, $schoolId) {
            // 1. Initialize user credentials node
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make(Str::random(12)), 
                'user_type' => 'teacher',
                'school_id' => $schoolId,
            ]);

            // 2. Map system record properties to sub-profile
            Faculty::create([
                'school_id' => $schoolId,
                'user_id' => $user->id,
                'faculty_id_number' => 'FAC-' . date('Y') . '-' . strtoupper(Str::random(4)),
                'designation' => $request->designation,
                'department' => $request->department,
                'phone_number' => $request->phone_number,
                'joining_date' => $request->joining_date,
                'status' => 'active',
            ]);
        });

        return redirect()->route('admin.faculty.index')
            ->with('success', 'Faculty profile instance constructed successfully.');
    }

    /**
     * Update the targeted faculty properties profile dataset.
     */
    public function update(Request $request, $id)
    {
        $schoolId = session('school_id') ?? 1;
        $faculty = Faculty::where('school_id', $schoolId)->findOrFail($id);

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($faculty->user_id)],
            'designation' => ['required', 'string', 'max:255'],
            'department' => ['required', 'string', 'max:255'],
            'phone_number' => ['nullable', 'string', 'max:50'],
            'status' => ['required', Rule::in(['active', 'suspended', 'on_leave'])],
        ]);

        DB::transaction(function () use ($request, $faculty) {
            $faculty->user->update([
                'name' => $request->name,
                'email' => $request->email,
            ]);

            $faculty->update($request->only(['designation', 'department', 'phone_number', 'status']));
        });

        return redirect()->route('admin.faculty.index')
            ->with('success', 'Faculty workspace matrix metrics updated.');
    }

    /**
     * 1. Render assignments control panel matrix
     */
    public function assignmentsIndex()
    {
        $assignments = CourseAssignment::with(['faculty', 'program', 'academicPeriod'])->get();
        
        // Note: Checking lowercase 'active' to match your store method status format
        $faculties = Faculty::where('status', 'active')->get(); 
        $programs = AcademicProgram::all(); 
        $periods = AcademicPeriod::all(); 

        return view('admin.faculty.assignments', compact('assignments', 'faculties', 'programs', 'periods'));
    }

    /**
     * 2. Store assignment record
     */
    public function storeAssignment(Request $request)
    {
        $request->validate([
            'faculty_id' => 'required|exists:faculties,id',
            'program_id' => 'required|exists:academic_programs,id',
            'academic_period_id' => 'required|exists:academic_periods,id',
            'section_name' => 'nullable|string|max:100',
            'schedule_time' => 'nullable|string|max:255',
        ]);

        CourseAssignment::create($request->all());

        return redirect()->back()->with('success', 'Faculty successfully assigned to course track!');
    }

    /**
     * 3. Remove assignment record
     */
    public function destroyAssignment($id)
    {
        $assignment = CourseAssignment::findOrFail($id);
        $assignment->delete();

        return redirect()->back()->with('success', 'Assignment retracted successfully.');
    }
}