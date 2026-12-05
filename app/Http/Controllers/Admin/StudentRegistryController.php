<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\AcademicProgram;
use App\Models\AcademicPeriod;
use App\Models\StudentLedger;
use App\Models\Enrollment;
use App\Models\Invoice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StudentRegistryController extends Controller
{
    // ==========================================
    // 1. ALL REGISTERED STUDENTS (ROSTER)
    // ==========================================
    public function index()
    {
        $schoolId = Auth::user()->school_id;
        
        // Fetch all students scoped to this school along with their current program track
        $students = Student::where('school_id', $schoolId)
            ->with(['enrollments.program'])
            ->latest()
            ->get();

        // Needed for dropdown selection filters or manual creation overlays
        $programs = AcademicProgram::where('school_id', $schoolId)->get();
        $periods = AcademicPeriod::where('school_id', $schoolId)->get();

        return view('admin.students.index', compact('students', 'programs', 'periods'));
    }

    // Manual profile insertion (useful for standalone onboarding)
    public function store(Request $request)
    {
        $schoolId = Auth::user()->school_id;

        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => "required|email|unique:students,email,NULL,id,school_id,{$schoolId}", // Unique scope to tenant
            'phone' => 'nullable|string|max:20',
            'date_of_birth' => 'required|date',
            'academic_program_id' => 'required|exists:academic_programs,id',
            'academic_period_id' => 'required|exists:academic_periods,id',
        ]);

        // Auto-generate a sequential custom Student ID Number (e.g., STU-2026-0001)
        $currentYear = date('Y');
        $lastStudent = Student::where('school_id', $schoolId)
            ->where('student_id_number', 'LIKE', "STU-{$currentYear}-%")
            ->latest()
            ->first();

        $sequence = $lastStudent ? ((int) substr($lastStudent->student_id_number, -4)) + 1 : 1;
        $studentIdNumber = 'STU-' . $currentYear . '-' . str_pad($sequence, 4, '0', STR_PAD_LEFT);

        // 1. Core Profile
        $student = Student::create([
            'school_id' => $schoolId,
            'student_id_number' => $studentIdNumber,
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'email' => $request->email,
            'phone' => $request->phone,
            'date_of_birth' => $request->date_of_birth,
            'status' => 'active',
        ]);

        // 2. Active Enrollment Bridge
        Enrollment::create([
            'student_id' => $student->id,
            'academic_program_id' => $request->academic_program_id,
            'academic_period_id' => $request->academic_period_id,
            'enrollment_date' => now(),
            'status' => 'enrolled',
        ]);

        return redirect()->back()->with('success', "Student Profile initialized cleanly as {$studentIdNumber}!");
    }

    // ==========================================
    // 2. STUDENT PROFILES (INDIVIDUAL MATRIX)
    // ==========================================
    public function show($id)
    {
        $schoolId = Auth::user()->school_id;
        
        // Securely pull details belonging strictly to this client tenant
        $student = Student::where('school_id', $schoolId)
            ->with(['enrollments.program', 'enrollments.period', 'ledgers.period'])
            ->findOrFail($id);

        return view('admin.students.show', compact('student'));
    }

    public function update(Request $request, $id)
    {
        $schoolId = Auth::user()->school_id;
        $student = Student::where('school_id', $schoolId)->findOrFail($id);

        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => "required|email|unique:students,email,{$student->id},id,school_id,{$schoolId}", // Kept unique constraint safe to tenant
            'phone' => 'nullable|string|max:20',
            'status' => 'required|in:active,suspended,graduated,on_leave',
        ]);

        $student->update($request->only(['first_name', 'last_name', 'email', 'phone', 'status']));

        return redirect()->back()->with('success', 'Student record adjustments executed successfully.');
    }

    // ==========================================
    // 3. TUITION & FEES FINANCIAL LEDGER
    // ==========================================
    public function financialIndex()
    {
        $schoolId = Auth::user()->school_id;

        // Pull active transactions with cross-relations back to profiles
        $transactions = StudentLedger::whereHas('student', function ($query) use ($schoolId) {
                $query->where('school_id', $schoolId);
            })
            ->with(['student', 'period'])
            ->latest()
            ->get();

        // Step A: Build an active ledger register of all dynamic credit payments received
        // Grouped together by Student, Academic Term, and Fee Category
        $creditsRegistry = $transactions->where('transaction_type', 'credit')
            ->groupBy(function($item) {
                return $item->student_id . '-' . $item->academic_period_id . '-' . strtolower($item->fee_category);
            })->map(function($group) {
                return $group->sum('amount');
            });

        // Step B: Match debits (charges) against the computed payment pool to set is_settled status
        foreach ($transactions as $txn) {
            if ($txn->transaction_type === 'debit') {
                $key = $txn->student_id . '-' . $txn->academic_period_id . '-' . strtolower($txn->fee_category);
                $totalPaid = $creditsRegistry->get($key, 0);

                if ($totalPaid >= $txn->amount) {
                    $txn->is_settled = true;
                    // Deduct matching payments from registry to handle multiple matching charges cleanly
                    $creditsRegistry->put($key, $totalPaid - $txn->amount);
                } else {
                    $txn->is_settled = false;
                }
            }
        }

        // Premium Metric Computations (Scoped strictly to current Tenant)
        $totalDebits = StudentLedger::whereHas('student', function ($query) use ($schoolId) {
                $query->where('school_id', $schoolId);
            })->where('transaction_type', 'debit')->sum('amount');

        $totalCredits = StudentLedger::whereHas('student', function ($query) use ($schoolId) {
                $query->where('school_id', $schoolId);
            })->where('transaction_type', 'credit')->sum('amount');

        // Fallback Strategy: If the ledger metrics return zero, check the invoice registry 
        // to display real-time values populated by gateway simulations
        if ($totalDebits == 0) {
            $totalDebits = Invoice::whereHas('user', function ($query) use ($schoolId) {
                $query->where('school_id', $schoolId);
            })->where('status', '!=', 'draft')->sum('total_amount');
        }

        if ($totalCredits == 0) {
            $totalCredits = Invoice::whereHas('user', function ($query) use ($schoolId) {
                $query->where('school_id', $schoolId);
            })->where('status', 'paid')->sum('total_amount');
        }

        $netBalance = $totalDebits - $totalCredits;

        $students = Student::where('school_id', $schoolId)->get();
        $periods = AcademicPeriod::where('school_id', $schoolId)->get();

        return view('admin.students.financials', compact(
            'transactions', 
            'students', 
            'periods', 
            'totalDebits', 
            'totalCredits', 
            'netBalance'
        ));
    }

    public function storeTransaction(Request $request)
    {
        $schoolId = Auth::user()->school_id;

        // 1. Sanitize input array securely
        $validatedData = $request->validate([
            'student_id' => 'required|exists:students,id',
            'academic_period_id' => 'required|exists:academic_periods,id',
            'transaction_type' => 'required|in:debit,credit',
            'fee_category' => 'required|in:tuition,admission,library,lab,other',
            'amount' => 'required|numeric|min:0.01',
            'transaction_date' => 'required|date',
            'payment_method' => 'nullable|required_if:transaction_type,credit|string|max:50',
            'reference_no' => 'nullable|string|max:100',
            'notes' => 'nullable|string|max:500',
        ]);

        // 2. Multi-Tenant Check: Ensure the student profile belongs to this school
        $student = Student::where('id', $validatedData['student_id'])
            ->where('school_id', $schoolId)
            ->firstOrFail();

        // 3. Ensure academic period also belongs to this school
        $period = AcademicPeriod::where('id', $validatedData['academic_period_id'])
            ->where('school_id', $schoolId)
            ->firstOrFail();

        // 4. Secure Database write using purely sanitized inputs
        StudentLedger::create($validatedData);

        return redirect()->back()->with('success', 'Ledger balances recalculated and matched successfully.');
    }

    public function printReceipt($id)
    {
        $schoolId = Auth::user()->school_id;

        // Securely grab the transaction instance scoped strictly back to our active student
        $transaction = StudentLedger::whereHas('student', function ($query) use ($schoolId) {
                $query->where('school_id', $schoolId);
            })
            ->with(['student.enrollments.program', 'period'])
            ->findOrFail($id);

        return view('admin.students.receipt', compact('transaction'));
    }
}