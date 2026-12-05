@extends('layouts.admin')

@section('title', 'Faculty Roster Management Matrix')

@push('styles')
<style>
    /* Styling elements matched exactly with your existing design system */
    .action-panel-card { 
        background: var(--card-bg); 
        border-radius: 16px; 
        padding: 24px; 
        border: 1px solid var(--border-smooth); 
        box-shadow: var(--shadow-sm); 
        margin-bottom: 24px; 
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    
    .table-container-card { 
        padding: 0; 
        overflow: hidden; 
        border: 1px solid var(--border-smooth); 
        box-shadow: var(--shadow-sm); 
        width: 100%; 
        background: var(--card-bg); 
        border-radius: 20px; 
    }
    
    table { width: 100%; border-collapse: collapse; text-align: left; }
    th { 
        padding: 18px 24px; 
        font-size: 12px; 
        color: var(--text-muted); 
        font-weight: 700; 
        text-transform: uppercase; 
        letter-spacing: 0.5px; 
        background: #fafafa; 
        border-bottom: 1px solid var(--border-smooth); 
    }
    td { 
        padding: 18px 24px; 
        font-size: 14px; 
        border-bottom: 1px solid var(--border-smooth); 
        color: #334155; 
        vertical-align: middle; 
    }
    
    /* Interactive status badges */
    .status-badge { 
        display: inline-flex; 
        align-items: center; 
        gap: 6px; 
        font-size: 11px; 
        font-weight: 700; 
        padding: 4px 10px; 
        border-radius: 30px; 
        text-transform: uppercase; 
    }
    .input-element {
    padding: 12px;
    border-radius: 10px;
    border: 1px solid var(--border-smooth);
    outline: none;
    font-size: 13px;
    background: white;
    
    /* ADD THESE TO NORMALIZE HEIGHTS ACROSS ALL INPUT TYPES */
    height: 45px;
    box-sizing: border-box;
    line-height: 1;
}
    .status-badge.active { background: #ecfdf5; color: #10b981; }
    .status-badge.suspended { background: #fef2f2; color: #dc2626; }
    .status-badge.on_leave { background: #fffbeb; color: #d97706; }

    /* Theme Primary and Accent Buttons */
    .btn-theme-primary {
        background: #4f46e5;
        color: white;
        border: none;
        padding: 10px 18px;
        border-radius: 10px;
        font-weight: 600;
        font-size: 13px;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        text-decoration: none;
        transition: background 0.15s ease;
    }
    .btn-theme-primary:hover {
        background: #4338ca;
    }

    .btn-theme-success {
        background: #10b981;
        color: white;
        border: none;
        padding: 12px 20px;
        border-radius: 10px;
        font-weight: 600;
        font-size: 13px;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        text-decoration: none;
    }
    .btn-theme-success:hover {
        background: #059669;
    }

    .action-btn-trigger { 
        border: 1px solid var(--border-smooth); 
        padding: 6px 12px; 
        border-radius: 6px; 
        background: white; 
        font-size: 12px; 
        font-weight: 600; 
        cursor: pointer; 
        text-decoration: none; 
        color: #475569; 
        display: inline-flex; 
        align-items: center; 
        gap: 4px; 
    }
    .action-btn-trigger:hover { border-color: #4f46e5; color: #4f46e5; }

    /* Custom System Modals Layer */
    .custom-modal-backdrop {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(15, 23, 42, 0.4);
        backdrop-filter: blur(4px);
        z-index: 9999;
        align-items: center;
        justify-content: center;
    }
    .custom-modal-card {
        background: var(--card-bg);
        border: 1px solid var(--border-smooth);
        border-radius: 16px;
        width: 100%;
        max-width: 500px;
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
        overflow: hidden;
    }
    .modal-card-header {
        padding: 18px 24px;
        background: #fafafa;
        border-bottom: 1px solid var(--border-smooth);
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .modal-card-body {
        padding: 24px;
    }
    .input-wrapper-item {
        display: flex;
        flex-direction: column;
        gap: 6px;
        margin-bottom: 16px;
    }
    .input-wrapper-item label {
        font-size: 11px;
        font-weight: 700;
        color: var(--text-muted);
        text-transform: uppercase;
    }
    .input-element {
        padding: 12px;
        border-radius: 10px;
        border: 1px solid var(--border-smooth);
        outline: none;
        font-size: 13px;
        background: white;
    }
    .input-element:focus {
        border-color: #4f46e5;
    }
</style>
@endpush

@section('content')
    <!-- Top Header -->
    <div style="margin-bottom: 32px; display: flex; justify-content: space-between; align-items: center;">
        <div>
            <h2 style="font-size: 24px; font-weight: 800; color: var(--text-main); letter-spacing: -0.5px;">Faculty Roster</h2>
            <p style="color: var(--text-muted); font-size: 14px; margin-top: 4px;">Manage, register, and monitor academic department leads and lecturers</p>
        </div>
        <button onclick="openModal('createFacultyModal')" class="btn-theme-success">
            <i class="fa-solid fa-plus"></i> Add Faculty Member
        </button>
    </div>

    <!-- Alert Messaging -->
    @if(session('success'))
        <div style="padding: 16px; background: #ecfdf5; border: 1px solid #a7f3d0; border-radius: 12px; color: #065f46; font-weight: 600; font-size: 14px; margin-bottom: 24px; display: flex; align-items: center; gap: 8px;">
            <i class="fa-solid fa-circle-check" style="color: #10b981;"></i>
            {{ session('success') }}
        </div>
    @endif

    <!-- Core Interactive Data Matrix Grid -->
    <div class="table-container-card">
        <div style="overflow-x: auto;">
            <table>
                <thead>
                    <tr>
                        <th>Faculty Member</th>
                        <th>ID & Department</th>
                        <th>Designation</th>
                        <th style="width: 140px;">Status</th>
                        <th style="width: 120px; text-align: right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($faculties as $faculty)
                        <tr>
                            <td>
                                <div style="display: flex; align-items: center; gap: 12px;">
                                    <div style="width: 40px; height: 40px; border-radius: 50%; background: #eff6ff; border: 1px solid #bfdbfe; color: #3b82f6; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 14px;">
                                        {{ strtoupper(substr($faculty->user->name, 0, 2)) }}
                                    </div>
                                    <div>
                                        <div style="font-weight: 700; color: #1e293b;">{{ $faculty->user->name }}</div>
                                        <div style="font-size: 12px; color: var(--text-muted);">{{ $faculty->user->email }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span style="font-family: monospace; font-weight: 700; color: #4f46e5; background: #f5f3ff; padding: 2px 8px; border-radius: 4px; font-size: 12px;">
                                    {{ $faculty->faculty_id_number }}
                                </span>
                                <div style="font-size: 12px; color: var(--text-muted); margin-top: 4px;">{{ $faculty->department }}</div>
                            </td>
                            <td>
                                <div style="font-weight: 600; color: #334155;">{{ $faculty->designation }}</div>
                                <div style="font-size: 11px; color: var(--text-muted);">Joined: {{ $faculty->joining_date ? $faculty->joining_date->format('M d, Y') : 'N/A' }}</div>
                            </td>
                            <td>
                                <span class="status-badge {{ $faculty->status }}">
                                    {{ str_replace('_', ' ', $faculty->status) }}
                                </span>
                            </td>
                            <td style="text-align: right;">
                                <button onclick="openEditModal({{ json_encode($faculty) }}, {{ json_encode($faculty->user) }})" class="action-btn-trigger">
                                    <i class="fa-solid fa-pen-to-square"></i> Edit
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="text-align: center; padding: 64px; color: var(--text-muted);">
                                <i class="fa-solid fa-chalkboard-user" style="font-size: 32px; color: #cbd5e1; display: block; margin-bottom: 12px;"></i>
                                No active faculty registry profiles found in this workspace context.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($faculties->hasPages())
            <div style="padding: 24px; border-top: 1px solid var(--border-smooth); background: #fafafa;">
                {{ $faculties->links('pagination::simple-bootstrap-5') }}
            </div>
        @endif
    </div>

    <!-- ==================== CUSTOM MODALS LAYER ==================== -->

    <!-- 1. CREATE FACULTY MODAL -->
    <div id="createFacultyModal" class="custom-modal-backdrop">
        <div class="custom-modal-card">
            <div class="modal-card-header">
                <h3 style="font-size: 16px; font-weight: 800; color: var(--text-main); margin: 0;">Add Faculty Member</h3>
                <i class="fa-solid fa-xmark" style="cursor: pointer; color: var(--text-muted); font-size: 18px;" onclick="closeModal('createFacultyModal')"></i>
            </div>
            <form action="{{ route('admin.faculty.store') }}" method="POST">
                @csrf
                <div class="modal-card-body">
                    <div class="input-wrapper-item">
                        <label>Full Name</label>
                        <input type="text" name="name" required class="input-element">
                    </div>
                    <div class="input-wrapper-item">
                        <label>Email Address (Login Identity)</label>
                        <input type="email" name="email" required class="input-element">
                    </div>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                        <div class="input-wrapper-item">
                            <label>Designation</label>
                            <input type="text" name="designation" placeholder="e.g. Professor" required class="input-element">
                        </div>
                        <div class="input-wrapper-item">
                            <label>Department</label>
                            <input type="text" name="department" placeholder="e.g. CS" required class="input-element">
                        </div>
                    </div>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 8px;">
                        <div class="input-wrapper-item">
                            <label>Contact Phone</label>
                            <input type="text" name="phone_number" class="input-element">
                        </div>
                        <div class="input-wrapper-item">
                            <label>Joining Date</label>
                            <input type="date" name="joining_date" required class="input-element">
                        </div>
                    </div>
                </div>
                <div style="padding: 18px 24px; background: #fafafa; border-top: 1px solid var(--border-smooth); display: flex; justify-content: flex-end; gap: 12px;">
                    <button type="button" class="action-btn-trigger" style="padding: 10px 20px;" onclick="closeModal('createFacultyModal')">Cancel</button>
                    <button type="submit" class="btn-theme-primary">Save Record</button>
                </div>
            </form>
        </div>
    </div>

    <!-- 2. EDIT FACULTY MODAL -->
    <div id="editFacultyModal" class="custom-modal-backdrop">
        <div class="custom-modal-card">
            <div class="modal-card-header">
                <h3 style="font-size: 16px; font-weight: 800; color: var(--text-main); margin: 0;">Edit Faculty Profile</h3>
                <i class="fa-solid fa-xmark" style="cursor: pointer; color: var(--text-muted); font-size: 18px;" onclick="closeModal('editFacultyModal')"></i>
            </div>
            <form id="editForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-card-body">
                    <div class="input-wrapper-item">
                        <label>Full Name</label>
                        <input type="text" id="edit_name" name="name" required class="input-element">
                    </div>
                    <div class="input-wrapper-item">
                        <label>Email Address</label>
                        <input type="email" id="edit_email" name="email" required class="input-element">
                    </div>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                        <div class="input-wrapper-item">
                            <label>Designation</label>
                            <input type="text" id="edit_designation" name="designation" required class="input-element">
                        </div>
                        <div class="input-wrapper-item">
                            <label>Department</label>
                            <input type="text" id="edit_department" name="department" required class="input-element">
                        </div>
                    </div>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 8px;">
                        <div class="input-wrapper-item">
                            <label>Contact Phone</label>
                            <input type="text" id="edit_phone_number" name="phone_number" class="input-element">
                        </div>
                        <div class="input-wrapper-item">
                            <label>Account Status</label>
                            <select id="edit_status" name="status" class="input-element">
                                <option value="active">Active</option>
                                <option value="suspended">Suspended</option>
                                <option value="on_leave">On Leave</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div style="padding: 18px 24px; background: #fafafa; border-top: 1px solid var(--border-smooth); display: flex; justify-content: flex-end; gap: 12px;">
                    <button type="button" class="action-btn-trigger" style="padding: 10px 20px;" onclick="closeModal('editFacultyModal')">Cancel</button>
                    <button type="submit" class="btn-theme-primary">Update Workspace</button>
                </div>
            </form>
        </div>
    </div>

    <!-- JS Logic Control Matrix -->
    <script>
        function openModal(id) {
            document.getElementById(id).style.display = 'flex';
        }

        function closeModal(id) {
            document.getElementById(id).style.display = 'none';
        }

        function openEditModal(faculty, user) {
            document.getElementById('editForm').action = `/admin/faculty-roster/${faculty.id}`;
            document.getElementById('edit_name').value = user.name;
            document.getElementById('edit_email').value = user.email;
            document.getElementById('edit_designation').value = faculty.designation;
            document.getElementById('edit_department').value = faculty.department;
            document.getElementById('edit_phone_number').value = faculty.phone_number || '';
            document.getElementById('edit_status').value = faculty.status;

            openModal('editFacultyModal');
        }
    </script>
@endsection