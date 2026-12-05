<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CourseAssignment;
use App\Models\StudentRegistration; 
use Illuminate\Support\Facades\Auth;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class RegistrationController extends Controller
{
    public function index()
    {
        // 1. Fetch available schedules built by the Admin
        $availableAssignments = CourseAssignment::with(['program', 'faculty', 'academicPeriod'])->get();
        
        // 2. Fetch current draft choices items chosen by the authenticated student user
        $currentDraft = StudentRegistration::where('user_id', Auth::id())
            ->where('status', 'draft') // Make sure only draft items appear here
            ->with(['courseAssignment.program', 'courseAssignment.faculty'])
            ->get();

        return view('student.registration', compact('availableAssignments', 'currentDraft'));
    }

    public function addSection(Request $request)
    {
        $request->validate([
            'course_assignment_id' => 'required|exists:course_assignments,id'
        ]);

        $assignment = CourseAssignment::findOrFail($request->course_assignment_id);
        $userId = Auth::id();

        // Check if the course assignment is already added in the student's draft
        $alreadyAdded = StudentRegistration::where('user_id', $userId)
            ->where('course_assignment_id', $assignment->id)
            ->where('status', 'draft')
            ->exists();

        if ($alreadyAdded) {
            return response()->json([
                'success' => false,
                'message' => "You have already added this course assignment schedule to your panel workspace."
            ], 422);
        }

        // Create the registration line choice entry
        StudentRegistration::create([
            'user_id' => $userId,
            'course_assignment_id' => $assignment->id,
            'status' => 'draft'
        ]);

        return response()->json([
            'success' => true, 
            'message' => 'Course assignment successfully added to your draft timeline!'
        ]);
    }

    public function checkout(Request $request)
    {
        $userId = Auth::id();

        // Get all current draft selections
        $draftItems = StudentRegistration::where('user_id', $userId)
            ->where('status', 'draft')
            ->with('courseAssignment.program')
            ->get();

        if ($draftItems->isEmpty()) {
            return response()->json(['success' => false, 'message' => 'Your workspace draft timeline is empty.'], 422);
        }

        // Wrap everything securely in a transaction
        DB::transaction(function () use ($userId, $draftItems) {
            $totalAmount = 0;
            
            // Calculate total sum dynamically
            foreach ($draftItems as $item) {
                $totalAmount += $item->courseAssignment->program->price ?? 0;
            }

            // 1. Generate Invoice Root Entry (Fixed the structural array assignment typo here)
            $invoice = Invoice::create([
                'user_id' => $userId,
                'invoice_number' => 'INV-' . date('Ymd') . '-' . Str::upper(Str::random(4)),
                'total_amount' => $totalAmount,
                'status' => 'unpaid'
            ]);

            // 2. Map items out and update advising lines status
            foreach ($draftItems as $item) {
                $programName = $item->courseAssignment->program->name ?? 'Course';
                $section = $item->courseAssignment->section_name ?? 'A';

                InvoiceItem::create([
                    'invoice_id' => $invoice->id,
                    'course_assignment_id' => $item->course_assignment_id,
                    'name' => "{$programName} (Section {$section})",
                    'amount' => $item->courseAssignment->program->price ?? 0
                ]);

                // Update status from 'draft' to 'registered' so it clears out of the advising view
                $item->update(['status' => 'registered']);
            }
        });

        return response()->json([
            'success' => true,
            'message' => 'Registration confirmed! Invoice has been generated in your Ledger workspace.'
        ]);
    }
} // <- The method is now safely nestled inside the class bracket!