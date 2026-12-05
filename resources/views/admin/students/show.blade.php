@extends('layouts.admin')

@section('title', 'Student Profile Matrix')

@push('styles')
<style>
    .profile-grid { display: grid; grid-template-columns: 1fr 2fr; gap: 24px; margin-top: 24px; }
    .profile-card { background: #ffffff; border: 1px solid #e2e8f0; border-radius: 16px; padding: 24px; box-shadow: 0 1px 3px rgba(0,0,0,0.05); }
    
    .meta-label { font-size: 11px; font-weight: 700; color: #64748b; text-transform: uppercase; margin-bottom: 4px; }
    .meta-value { font-size: 14px; color: #1e293b; font-weight: 600; margin-bottom: 16px; }
    
    .status-pill { display: inline-flex; align-items: center; font-size: 11px; font-weight: 700; padding: 4px 10px; border-radius: 20px; text-transform: uppercase; }
    .status-pill.active { background: #ecfdf5; color: #10b981; }
    .status-pill.suspended { background: #fef2f2; color: #ef4444; }
    .status-pill.on_leave { background: #fffbeb; color: #f59e0b; }
    .status-pill.graduated { background: #eff6ff; color: #3b82f6; }

    .form-group { display: flex; flex-direction: column; gap: 6px; margin-bottom: 16px; }
    .form-group label { font-size: 11px; font-weight: 700; color: #64748b; text-transform: uppercase; }
    .form-input { padding: 10px 14px; border-radius: 8px; border: 1px solid #cbd5e1; font-size: 14px; outline: none; background: white; color: #334155; }
    .form-input:focus { border-color: #4f46e5; }
    
    .btn-save { background: #4f46e5; color: white; border: none; padding: 10px 20px; border-radius: 8px; font-weight: 700; cursor: pointer; font-size: 13px; }
    .btn-save:hover { background: #4338ca; }

    .mini-table { width: 100%; border-collapse: collapse; margin-top: 12px; }
    .mini-table th { font-size: 11px; color: #64748b; text-transform: uppercase; padding: 10px; border-bottom: 1px solid #e2e8f0; background: #fafafa; text-align: left; }
    .mini-table td { padding: 12px 10px; font-size: 13px; border-bottom: 1px solid #f1f5f9; }
</style>
@endpush

@section('content')
    <div>
        <a href="{{ route('admin.students.index') }}" style="text-decoration: none; color: #4f46e5; font-size: 14px; font-weight: 600; display: inline-flex; align-items: center; gap: 6px;">
            <i class="fa-solid fa-arrow-left"></i> Return to Registry Roster
        </a>
        <h2 style="font-size: 24px; font-weight: 800; color: #1e293b; letter-spacing: -0.5px; margin: 12px 0 4px 0;">
            Profile Matrix: {{ $student->first_name }} {{ $student->last_name }}
        </h2>
        <p style="color: #64748b; font-size: 14px; margin: 0;">System Identifier Number: <span style="font-family: monospace; font-weight: 700; color: #4f46e5;">{{ $student->student_id_number }}</span></p>
    </div>

    @if(session('success'))
        <div style="background: #ecfdf5; border: 1px solid #10b981; color: #065f46; padding: 14px; border-radius: 8px; font-size: 14px; font-weight: 600; margin: 20px 0 0 0;">
            <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
        </div>
    @endif

    <div class="profile-grid">
        <!-- LEFT PANEL: MANAGEMENT / CONFIG -->
        <div class="profile-card" style="display: block;">
            <h3 style="margin-top: 0; margin-bottom: 20px; font-size: 16px; font-weight: 800; color: #0f172a;">Lifecycle Operations</h3>
            
            <form action="{{ route('admin.students.update', $student->id) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="form-group">
                    <label>First Name</label>
                    <input type="text" name="first_name" class="form-input" value="{{ $student->first_name }}" required>
                </div>
                <div class="form-group">
                    <label>Last Name</label>
                    <input type="text" name="last_name" class="form-input" value="{{ $student->last_name }}" required>
                </div>
                <div class="form-group">
                    <label>Email Address</label>
                    <input type="email" name="email" class="form-input" value="{{ $student->email }}" required>
                </div>
                <div class="form-group">
                    <label>Phone Line</label>
                    <input type="text" name="phone" class="form-input" value="{{ $student->phone }}">
                </div>
                <div class="form-group" style="margin-bottom: 24px;">
                    <label>System Lifecycle Status</label>
                    <select name="status" class="form-input" required>
                        <option value="active" {{ $student->status == 'active' ? 'selected' : '' }}>Active Status</option>
                        <option value="suspended" {{ $student->status == 'suspended' ? 'selected' : '' }}>Suspended</option>
                        <option value="on_leave" {{ $student->status == 'on_leave' ? 'selected' : '' }}>On Academic Leave</option>
                        <option value="graduated" {{ $student->status == 'graduated' ? 'selected' : '' }}>Graduated Alumnus</option>
                    </select>
                </div>
                
                <button type="submit" class="btn-save" style="width: 100%;">Commit Adjustments</button>
            </form>
        </div>

        <!-- RIGHT PANEL: TRACK METRICS & LEDGER OVERVIEW -->
        <div style="display: flex; flex-direction: column; gap: 24px;">
            
            <!-- Academic Mappings -->
            <div class="profile-card">
                <h3 style="margin-top: 0; margin-bottom: 16px; font-size: 16px; font-weight: 800; color: #0f172a;">Academic Maps & Enrollments</h3>
                <table class="mini-table">
                    <thead>
                        <tr>
                            <th>Program Particulars</th>
                            <th>Execution Term</th>
                            <th>Enrollment Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($student->enrollments as $enrollment)
                            <tr>
                                <td style="font-weight: 600; color: #1e293b;">{{ $enrollment->program->name }} ({{ $enrollment->program->code }})</td>
                                <td>{{ $enrollment->period->name }}</td>
                                <td style="color: #64748b;">{{ $enrollment->enrollment_date }}</td>
                                <td>
                                    <span style="font-size: 11px; font-weight: bold; text-transform: uppercase; color: {{ $enrollment->status == 'enrolled' ? '#10b981' : '#64748b' }};">
                                        {{ $enrollment->status }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Balance Quick Tracker -->
            <div class="profile-card">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
                    <h3 style="margin: 0; font-size: 16px; font-weight: 800; color: #0f172a;">Financial Summary Statement</h3>
                    <div>
                        <span style="font-size: 12px; font-weight: 700; color: #64748b; text-transform: uppercase; margin-right: 6px;">Outstanding Balance:</span>
                        <span style="font-size: 16px; font-weight: 800; color: {{ $student->outstanding_balance > 0 ? '#ef4444' : '#10b981' }};">
                            ${{ number_format($student->outstanding_balance, 2) }}
                        </span>
                    </div>
                </div>

                <table class="mini-table">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Category</th>
                            <th>Type</th>
                            <th style="text-align: right;">Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($student->ledgers->take(5) as $ledger)
                            <tr>
                                <td style="color: #64748b;">{{ \Carbon\Carbon::parse($ledger->transaction_date)->format('M d, Y') }}</td>
                                <td style="font-weight: 500; text-transform: capitalize;">{{ $ledger->fee_category }}</td>
                                <td>
                                    <span style="font-size: 11px; font-weight: 700; text-transform: uppercase; color: {{ $ledger->transaction_type == 'debit' ? '#ef4444' : '#10b981' }};">
                                        {{ $ledger->transaction_type == 'debit' ? 'Charge' : 'Payment' }}
                                    </span>
                                </td>
                                <td style="text-align: right; font-weight: 600; color: #334155;">
                                    ${{ number_format($ledger->amount, 2) }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" style="text-align: center; color: #94a3b8; font-style: italic; padding: 16px;">No financial statements calculated for this matrix.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
                <div style="margin-top: 14px; text-align: right;">
                    <a href="{{ route('admin.students.financials') }}" style="font-size: 13px; font-weight: 700; color: #4f46e5; text-decoration: none;">Go to Global Ledger Panel &rarr;</a>
                </div>
            </div>

        </div>
    </div>
@endsection