@extends('layouts.admin')

@section('title', 'Student Registry')

@push('styles')
<style>
    .action-row-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; }
    .action-btn { background: #4f46e5; color: white; border: none; padding: 10px 20px; border-radius: 8px; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; gap: 8px; text-decoration: none; font-size: 13px; }
    .action-btn:hover { background: #4338ca; }
    
    .table-container-card { overflow: hidden; border: 1px solid var(--border-smooth, #e2e8f0); box-shadow: var(--shadow-sm, 0 1px 3px 0 rgba(0,0,0,0.1)); background: var(--card-bg, #ffffff); border-radius: 16px; width: 100%; }
    table { width: 100%; border-collapse: collapse; text-align: left; }
    th { padding: 16px 24px; font-size: 11px; color: #64748b; font-weight: 700; text-transform: uppercase; background: #fafafa; border-bottom: 1px solid #e2e8f0; }
    td { padding: 16px 24px; font-size: 14px; border-bottom: 1px solid #e2e8f0; color: #334155; vertical-align: middle; }
    
    /* Dynamic Badge Styling */
    .status-badge { display: inline-flex; align-items: center; font-size: 11px; font-weight: 700; padding: 2px 8px; border-radius: 20px; text-transform: uppercase; }
    .status-badge.active { background: #ecfdf5; color: #10b981; }
    .status-badge.suspended { background: #fef2f2; color: #ef4444; }
    .status-badge.on_leave { background: #fffbeb; color: #f59e0b; }
    .status-badge.graduated { background: #eff6ff; color: #3b82f6; }

    /* Interactive Modal Layout styles */
    .modal-overlay { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(15, 23, 42, 0.6); backdrop-filter: blur(4px); z-index: 999; justify-content: center; align-items: center; }
    .modal-card { background: white; border-radius: 16px; width: 100%; max-width: 550px; box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1); border: 1px solid #e2e8f0; overflow: hidden; animation: modalPop 0.25s ease-out; }
    
    .modal-header { padding: 20px 24px; border-bottom: 1px solid #f1f5f9; display: flex; justify-content: space-between; align-items: center; }
    .modal-body { padding: 24px; }
    .modal-footer { padding: 16px 24px; background: #f8fafc; border-top: 1px solid #f1f5f9; display: flex; justify-content: flex-end; gap: 8px; }
    
    .form-group { display: flex; flex-direction: column; gap: 6px; margin-bottom: 16px; }
    .form-group label { font-size: 11px; font-weight: 700; color: #64748b; text-transform: uppercase; }
    .form-input { padding: 10px 14px; border-radius: 8px; border: 1px solid #cbd5e1; font-size: 14px; outline: none; background: white; color: #334155; font-family: inherit; }
    .form-input:focus { border-color: #4f46e5; }

    .btn-neutral { background: white; border: 1px solid #cbd5e1; color: #475569; padding: 8px 16px; border-radius: 6px; cursor: pointer; font-weight: 600; font-size: 13px; }
    .btn-view { background: white; border: 1px solid #cbd5e1; color: #4f46e5; padding: 6px 12px; border-radius: 6px; cursor: pointer; font-size: 12px; text-decoration: none; display: inline-flex; align-items: center; gap: 4px; font-weight: 600; }
    .btn-view:hover { border-color: #4f46e5; background: #f5f3ff; }

    @keyframes modalPop {
        from { transform: scale(0.95); opacity: 0; }
        to { transform: scale(1); opacity: 1; }
    }
</style>
@endpush

@section('content')
    <div class="action-row-header">
        <div>
            <h2 style="font-size: 24px; font-weight: 800; color: #1e293b; letter-spacing: -0.5px;">Student Registry</h2>
            <p style="color: #64748b; font-size: 14px; margin: 4px 0 0 0;">Manage active academic rosters, programmatic mappings, and student life-cycles</p>
        </div>
        <button onclick="openStudentModal()" class="action-btn">
            <i class="fa-solid fa-user-plus"></i> Initialize Student Profile
        </button>
    </div>

    @if(session('success'))
        <div style="background: #ecfdf5; border: 1px solid #10b981; color: #065f46; padding: 14px; border-radius: 8px; font-size: 14px; font-weight: 600; margin-bottom: 24px;">
            <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
        </div>
    @endif

    <div class="table-container-card">
        <table>
            <thead>
                <tr>
                    <th>Student ID</th>
                    <th>Full Identity</th>
                    <th>Program Track</th>
                    <th style="text-align: center;">Status</th>
                    <th style="text-align: right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($students as $student)
                    <tr>
                        <td style="font-family: monospace; font-weight: 700; color: #4f46e5; letter-spacing: 0.5px;">
                            {{ $student->student_id_number }}
                        </td>
                        <td>
                            <div style="font-weight: 600; color: #1e293b;">{{ $student->first_name }} {{ $student->last_name }}</div>
                            <div style="font-size: 12px; color: #64748b; margin-top: 1px;">{{ $student->email }}</div>
                        </td>
                        <td>
                            @if($student->enrollments->where('status', 'enrolled')->first())
                                <div style="font-weight: 500; color: #334155;">
                                    {{ $student->enrollments->where('status', 'enrolled')->first()->program->name }}
                                </div>
                                <div style="font-size: 11px; color: #94a3b8; margin-top: 1px;">
                                    Intake Term: {{ $student->enrollments->where('status', 'enrolled')->first()->period->name }}
                                </div>
                            @else
                                <div style="font-size: 13px; color: #94a3b8; font-style: italic;">Unmapped Matrix</div>
                            @endif
                        </td>
                        <td style="text-align: center;">
                            <span class="status-badge {{ $student->status }}">
                                {{ str_replace('_', ' ', $student->status) }}
                            </span>
                        </td>
                        <td style="text-align: right;">
                            <a href="{{ route('admin.students.show', $student->id) }}" class="btn-view">
                                <i class="fa-solid fa-address-card"></i> View Profile
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align: center; padding: 32px; color: #94a3b8; font-size: 13px;">
                            <i class="fa-solid fa-folder-open" style="font-size: 20px; display: block; margin-bottom: 8px;"></i>
                            No active student rosters recorded yet.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- INITIALIZE PROFILE MODAL -->
    <div id="studentModal" class="modal-overlay">
        <div class="modal-card">
            <div class="modal-header">
                <h3 style="margin: 0; font-size: 16px; font-weight: 800;">Initialize Student Record</h3>
                <span onclick="closeStudentModal()" style="cursor: pointer; color: #94a3b8;"><i class="fa-solid fa-xmark"></i></span>
            </div>
            <form action="{{ route('admin.students.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div style="display: flex; gap: 12px;">
                        <div class="form-group" style="flex: 1;">
                            <label>First Name</label>
                            <input type="text" name="first_name" class="form-input" placeholder="e.g., John" required>
                        </div>
                        <div class="form-group" style="flex: 1;">
                            <label>Last Name</label>
                            <input type="text" name="last_name" class="form-input" placeholder="e.g., Doe" required>
                        </div>
                    </div>
                    
                    <div style="display: flex; gap: 12px;">
                        <div class="form-group" style="flex: 1;">
                            <label>Email Address</label>
                            <input type="email" name="email" class="form-input" placeholder="e.g., john.doe@domain.com" required>
                        </div>
                        <div class="form-group" style="flex: 1;">
                            <label>Phone Line</label>
                            <input type="text" name="phone" class="form-input" placeholder="e.g., +88017xxxxxxxx">
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Date of Birth</label>
                        <input type="date" name="date_of_birth" class="form-input" required>
                    </div>

                    <div class="form-group">
                        <label>Assign Academic Degree Program</label>
                        <select name="academic_program_id" class="form-input" required>
                            <option value="" disabled selected>Choose target program...</option>
                            @foreach($programs as $program)
                                <option value="{{ $program->id }}">{{ $program->code }} — {{ $program->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group" style="margin-bottom: 0;">
                        <label>Active Intake Enrollment Term</label>
                        <select name="academic_period_id" class="form-input" required>
                            <option value="" disabled selected>Select execution scope period...</option>
                            @foreach($periods as $period)
                                <option value="{{ $period->id }}">{{ $period->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" onclick="closeStudentModal()" class="btn-neutral">Cancel</button>
                    <button type="submit" class="action-btn">Register Matrix Account</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openStudentModal() {
            document.getElementById('studentModal').style.display = 'flex';
        }
        function closeStudentModal() {
            document.getElementById('studentModal').style.display = 'none';
        }
    </script>
@endsection