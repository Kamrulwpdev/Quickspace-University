@extends('layouts.admin')

@section('title', 'Admissions Enrollment Terms')

@push('styles')
<style>
    .action-row-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; }
    .action-btn { background: #0d9488; color: white; border: none; padding: 10px 20px; border-radius: 8px; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; gap: 8px; text-decoration: none; font-size: 13px; }
    .action-btn:hover { background: #0f766e; }
    
    .table-container-card { overflow: hidden; border: 1px solid var(--border-smooth, #e2e8f0); box-shadow: var(--shadow-sm, 0 1px 3px 0 rgba(0,0,0,0.1)); background: var(--card-bg, #ffffff); border-radius: 16px; width: 100%; }
    table { width: 100%; border-collapse: collapse; text-align: left; }
    th { padding: 16px 24px; font-size: 11px; color: #64748b; font-weight: 700; text-transform: uppercase; background: #fafafa; border-bottom: 1px solid #e2e8f0; }
    td { padding: 16px 24px; font-size: 14px; border-bottom: 1px solid #e2e8f0; color: #334155; vertical-align: middle; }
    
    .status-pill { display: inline-flex; align-items: center; gap: 4px; font-size: 11px; font-weight: 700; padding: 2px 8px; border-radius: 20px; text-transform: uppercase; }
    .status-pill.active { background: #ecfdf5; color: #10b981; }
    .status-pill.inactive { background: #f1f5f9; color: #64748b; }

    /* Interactive Modal Layout styles */
    .modal-overlay { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(15, 23, 42, 0.6); backdrop-filter: blur(4px); z-index: 999; justify-content: center; align-items: center; }
    .modal-card { background: white; border-radius: 16px; width: 100%; max-width: 500px; box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1); border: 1px solid #e2e8f0; overflow: hidden; animation: modalPop 0.25s ease-out; }
    
    .modal-header { padding: 20px 24px; border-bottom: 1px solid #f1f5f9; display: flex; justify-content: space-between; align-items: center; }
    .modal-body { padding: 24px; }
    .modal-footer { padding: 16px 24px; background: #f8fafc; border-top: 1px solid #f1f5f9; display: flex; justify-content: flex-end; gap: 8px; }
    
    .form-group { display: flex; flex-direction: column; gap: 6px; margin-bottom: 16px; }
    .form-group label { font-size: 11px; font-weight: 700; color: #64748b; text-transform: uppercase; }
    .form-input { padding: 10px 14px; border-radius: 8px; border: 1px solid #cbd5e1; font-size: 14px; outline: none; }
    .form-input:focus { border-color: #0d9488; }

    .btn-neutral { background: white; border: 1px solid #cbd5e1; color: #475569; padding: 8px 16px; border-radius: 6px; cursor: pointer; font-weight: 600; font-size: 13px; }
    .btn-danger { background: #fef2f2; border: 1px solid #fca5a5; color: #b91c1c; padding: 6px 12px; border-radius: 6px; cursor: pointer; font-size: 12px; display: inline-flex; align-items: center; gap: 4px; }
    .btn-danger:hover { background: #fee2e2; }
    .btn-edit { background: white; border: 1px solid #cbd5e1; color: #0d9488; padding: 6px 12px; border-radius: 6px; cursor: pointer; font-size: 12px; text-decoration: none; display: inline-flex; align-items: center; gap: 4px; }
    .btn-edit:hover { border-color: #0d9488; }

    @keyframes modalPop {
        from { transform: scale(0.95); opacity: 0; }
        to { transform: scale(1); opacity: 1; }
    }
</style>
@endpush

@section('content')
    <div class="action-row-header">
        <div>
            <h2 style="font-size: 24px; font-weight: 800; color: #1e293b; letter-spacing: -0.5px;">Admissions Enrollment Terms</h2>
            <p style="color: #64748b; font-size: 14px; margin: 10px;">Track ongoing intake semesters and academic term intervals</p>
        </div>
        <button onclick="openAddModal()" class="action-btn">
            <i class="fa-solid fa-calendar-plus"></i> Add Admissions Enrollment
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
                    <th>Term Label</th>
                    <th style="width: 250px;">Timeline Span</th>
                    <th style="width: 150px; text-align: center;">Active Loop</th>
                    <th style="width: 200px; text-align: right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($periods as $period)
                    <tr>
                        <td style="font-weight: 700; color: #1e293b;">{{ $period->name }}</td>
                        <td style="color: #475569;">
                            {{ $period->start_date->format('M d, Y') }} — {{ $period->end_date->format('M d, Y') }}
                        </td>
                        <td style="text-align: center;">
                            <span class="status-pill {{ $period->is_active ? 'active' : 'inactive' }}">
                                {{ $period->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td style="text-align: right;">
                            <div style="display: flex; gap: 6px; justify-content: flex-end;">
                                <button onclick="openEditModal({{ json_encode($period) }})" class="btn-edit">
                                    <i class="fa-solid fa-pen-to-square"></i> Edit
                                </button>
                                <form action="{{ route('admin.academics.periods.destroy', $period->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to remove this academic term?');" style="margin:0;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-danger">
                                        <i class="fa-solid fa-trash"></i> Delete
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" style="text-align: center; padding: 48px; color: #94a3b8;">
                            <i class="fa-solid fa-calendar-xmark" style="font-size: 24px; margin-bottom: 8px; display: block;"></i>
                            No enrollment terms initialized yet.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- ADD TERM MODAL -->
    <div id="addTermModal" class="modal-overlay">
        <div class="modal-card">
            <div class="modal-header">
                <h3 style="margin: 0; font-size: 16px; font-weight: 800;">Add Enrollment Term</h3>
                <span onclick="closeAddModal()" style="cursor: pointer; color: #94a3b8;"><i class="fa-solid fa-xmark"></i></span>
            </div>
            <form action="{{ route('admin.academics.periods.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label>Session Title Name</label>
                        <input type="text" name="name" class="form-input" placeholder="e.g., Fall 2026 / Spring 2027" required>
                    </div>
                    <div style="display: flex; gap: 12px;">
                        <div class="form-group" style="flex: 1;">
                            <label>Timeline Start</label>
                            <input type="date" name="start_date" class="form-input" required>
                        </div>
                        <div class="form-group" style="flex: 1;">
                            <label>Timeline End</label>
                            <input type="date" name="end_date" class="form-input" required>
                        </div>
                    </div>
                    <div style="display: flex; align-items: center; gap: 8px; margin-top: 8px;">
                        <input type="checkbox" name="is_active" id="add_is_active" value="1" checked>
                        <label for="add_is_active" style="font-size: 12px; font-weight: 700; color: #475569; cursor: pointer;">Set as active collection intake pipeline</label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" onclick="closeAddModal()" class="btn-neutral">Cancel</button>
                    <button type="submit" class="action-btn">Open Term Session</button>
                </div>
            </form>
        </div>
    </div>

    <!-- EDIT TERM MODAL -->
    <div id="editTermModal" class="modal-overlay">
        <div class="modal-card">
            <div class="modal-header">
                <h3 style="margin: 0; font-size: 16px; font-weight: 800;">Edit Enrollment Term</h3>
                <span onclick="closeEditModal()" style="cursor: pointer; color: #94a3b8;"><i class="fa-solid fa-xmark"></i></span>
            </div>
            <form id="editForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="form-group">
                        <label>Session Title Name</label>
                        <input type="text" name="name" id="edit_name" class="form-input" required>
                    </div>
                    <div style="display: flex; gap: 12px;">
                        <div class="form-group" style="flex: 1;">
                            <label>Timeline Start</label>
                            <input type="date" name="start_date" id="edit_start_date" class="form-input" required>
                        </div>
                        <div class="form-group" style="flex: 1;">
                            <label>Timeline End</label>
                            <input type="date" name="end_date" id="edit_end_date" class="form-input" required>
                        </div>
                    </div>
                    <div style="display: flex; align-items: center; gap: 8px; margin-top: 8px;">
                        <input type="checkbox" name="is_active" id="edit_is_active" value="1">
                        <label for="edit_is_active" style="font-size: 12px; font-weight: 700; color: #475569; cursor: pointer;">Set as active collection intake pipeline</label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" onclick="closeEditModal()" class="btn-neutral">Cancel</button>
                    <button type="submit" class="action-btn">Save Changes</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openAddModal() {
            document.getElementById('addTermModal').style.display = 'flex';
        }
        function closeAddModal() {
            document.getElementById('addTermModal').style.display = 'none';
        }
        function openEditModal(period) {
            // Format dates back to YYYY-MM-DD for standard browser inputs
            let startDate = new Date(period.start_date).toISOString().split('T')[0];
            let endDate = new Date(period.end_date).toISOString().split('T')[0];

            document.getElementById('edit_name').value = period.name;
            document.getElementById('edit_start_date').value = startDate;
            document.getElementById('edit_end_date').value = endDate;
            document.getElementById('edit_is_active').checked = period.is_active;
            document.getElementById('editForm').action = `/admin/academics/terms/${period.id}`;
            document.getElementById('editTermModal').style.display = 'flex';
        }
        function closeEditModal() {
            document.getElementById('editTermModal').style.display = 'none';
        }
    </script>
@endsection