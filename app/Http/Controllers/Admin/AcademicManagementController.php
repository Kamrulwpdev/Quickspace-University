<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademicPeriod;
use App\Models\AcademicProgram;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AcademicManagementController extends Controller
{
    // ==========================================
    // ACADEMIC PROGRAMS METHODS
    // ==========================================

    public function programsIndex()
    {
        $schoolId = Auth::user()->school_id;
        $programs = AcademicProgram::where('school_id', $schoolId)->get();
        return view('admin.academics.programs', compact('programs'));
    }

    public function storeProgram(Request $request) // <--- Changed from store to storeProgram
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50',
            'total_credits' => 'required|integer|min:1',
            'price' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'is_offered' => 'required|boolean',
        ]);

        AcademicProgram::create([
            'school_id' => Auth::user()->school_id,
            'name' => $request->name,
            'code' => strtoupper($request->code),
            'total_credits' => $request->total_credits,
            'price' => $request->price,
            'description' => $request->description,
            'is_offered' => (bool) $request->is_offered,
        ]);

        return redirect()->back()->with('success', 'Academic Program added successfully!');
    }

    public function updateProgram(Request $request, $id)
    {
        $program = AcademicProgram::where('school_id', Auth::user()->school_id)->findOrFail($id);
        
        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50',
            'total_credits' => 'required|integer|min:1',
            'price' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'is_offered' => 'required|boolean',
        ]);

        $program->update([
            'name' => $request->name,
            'code' => strtoupper($request->code),
            'description' => $request->description,
            'price' => $request->price, 
            'total_credits' => $request->total_credits,
            'is_offered' => (bool) $request->is_offered,
        ]);

        return redirect()->back()->with('success', 'Academic Program updated successfully!');
    }

    public function destroyProgram($id)
    {
        $program = AcademicProgram::where('school_id', Auth::user()->school_id)->findOrFail($id);
        $program->delete();

        return redirect()->back()->with('success', 'Academic Program deleted successfully!');
    }


    // ==========================================
    // ENROLLMENT TERMS (PERIODS) METHODS
    // ==========================================

    public function periodsIndex()
    {
        $schoolId = Auth::user()->school_id;
        $periods = AcademicPeriod::where('school_id', $schoolId)->orderBy('start_date', 'desc')->get();
        return view('admin.academics.periods', compact('periods'));
    }

    public function storePeriod(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
        ]);

        if ($request->has('is_active')) {
            AcademicPeriod::where('school_id', Auth::user()->school_id)->update(['is_active' => false]);
        }

        AcademicPeriod::create([
            'school_id' => Auth::user()->school_id,
            'name' => $request->name,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'is_active' => $request->has('is_active')
        ]);

        return redirect()->back()->with('success', 'Enrollment Term added successfully!');
    }

    public function updatePeriod(Request $request, $id)
    {
        $period = AcademicPeriod::where('school_id', Auth::user()->school_id)->findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
        ]);

        if ($request->has('is_active')) {
            AcademicPeriod::where('school_id', Auth::user()->school_id)->update(['is_active' => false]);
        }

        $period->update([
            'name' => $request->name,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'is_active' => $request->has('is_active')
        ]);

        return redirect()->back()->with('success', 'Enrollment Term updated successfully!');
    }

    public function destroyPeriod($id)
    {
        $period = AcademicPeriod::where('school_id', Auth::user()->school_id)->findOrFail($id);
        $period->delete();

        return redirect()->back()->with('success', 'Enrollment Term deleted successfully!');
    }
}