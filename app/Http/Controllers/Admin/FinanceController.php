<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Transaction; 
use App\Models\Student;     
use App\Models\AcademicPeriod; 
use Carbon\Carbon;
use App\Models\Payment;

class FinanceController extends Controller
{
    /**
     * Display the financial ledger dashboard matrix.
     */
    public function index()
    {
        // 1. Fetch data required for layouts and dropdowns with relation handling
        $transactions = Transaction::with(['student', 'period'])
            ->orderBy('transaction_date', 'desc')
            ->get();

        $students = Student::orderBy('first_name', 'asc')->get();
        $periods = AcademicPeriod::orderBy('id', 'desc')->get();

        // 2. Calculate Dashboard KPI aggregates
        $totalDebits = Transaction::where('transaction_type', 'debit')->sum('amount');
        $totalCredits = Transaction::where('transaction_type', 'credit')->sum('amount');
        $netBalance = $totalDebits - $totalCredits;

        // 3. Return view with datasets
        return view('admin.students.financials', compact(
            'transactions',
            'students',
            'periods',
            'totalDebits',
            'totalCredits',
            'netBalance'
        ));
    }

    /**
     * Store a newly created transaction statement entry in the ledger matrix.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id'         => 'required|exists:students,id',
            'academic_period_id' => 'required|exists:academic_periods,id',
            'transaction_type'   => 'required|in:debit,credit',
            'fee_category'       => 'required|in:tuition,admission,library,lab,other',
            'amount'             => 'required|numeric|min:0.01',
            'transaction_date'   => 'required|date',
            'reference_no'       => 'nullable|string|max:255',
            'payment_method'     => 'required_if:transaction_type,credit|nullable|string',
            'notes'              => 'nullable|string|max:500',
        ]);

        // Save ledger change entry to Database master log
        Transaction::create($validated);

        return redirect()->back()->with('success', 'Ledger transaction has been posted successfully!');
	    }

	   /**
     * Display online payment tracking statements matching the student portal layout.
     */
    public function onlinePayments()
    {
        // Fetch invoices that have been successfully paid online, eager loading the user relation
        $payments = \App\Models\Invoice::with(['user'])
            ->where('status', 'paid')
            ->orderBy('updated_at', 'desc')
            ->get();

        return view('admin.students.online_payments', compact('payments'));
    }

    public function showInvoice($id)
        {
            $invoice = \App\Models\Invoice::with(['user', 'items'])->findOrFail($id);
            
            // Renders the existing invoice view for admin display
            return view('student.ledger.show', compact('invoice'));
        }
}