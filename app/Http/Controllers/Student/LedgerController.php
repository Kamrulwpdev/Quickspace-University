<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use Illuminate\Support\Facades\Auth;

class LedgerController extends Controller
{
    public function index()
    {
        // Fetch all generated invoices for the authenticated student
        $invoices = Invoice::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();

        return view('student.ledger.index', compact('invoices'));
    }

    public function show($id)
    {
        // View specific itemized statement line footprints
        $invoice = Invoice::where('user_id', Auth::id())
            ->with('items')
            ->findOrFail($id);

        return view('student.ledger.show', compact('invoice'));
    }
}