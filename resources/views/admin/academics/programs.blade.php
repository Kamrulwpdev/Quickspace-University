@extends('layouts.admin')

@section('title', 'Academic Degree Programs')

@push('styles')
<style>
    .action-row-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; }
    .action-btn { background: #4f46e5; color: white; border: none; padding: 10px 20px; border-radius: 8px; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; gap: 8px; text-decoration: none; font-size: 13px; }
    .action-btn:hover { background: #4338ca; }
    
    .table-container-card { overflow: hidden; border: 1px solid var(--border-smooth, #e2e8f0); box-shadow: var(--shadow-sm, 0 1px 3px 0 rgba(0,0,0,0.1)); background: var(--card-bg, #ffffff); border-radius: 16px; width: 100%; }
    table { width: 100%; border-collapse: collapse; text-align: left; }
    th { padding: 16px 24px; font-size: 11px; color: #64748b; font-weight: 700; text-transform: uppercase; background: #fafafa; border-bottom: 1px solid #e2e8f0; }
    td { padding: 16px 24px; font-size: 14px; border-bottom: 1px solid #e2e8f0; color: #334155; vertical-align: middle; }
    
    /* Status Pills formatting */
    .status-pill { display: inline-flex; align-items: center; font-size: 11px; font-weight: 700; padding: 2px 8px; border-radius: 20px; text-transform: uppercase; }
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
    .form-input { padding: 10px 14px; border-radius: 8px; border: 1px solid #cbd5e1; font-size: 14px; outline: none; background: white; color: #334155; font-family: inherit; }
    .form-input:focus { border-color: #4f46e5; }
    textarea.form-input { resize: vertical; min-height: 80px; }

    .btn-neutral { background: white; border: 1px solid #cbd5e1; color: #475569; padding: 8px 16px; border-radius: 6px; cursor: pointer; font-weight: 600; font-size: 13px; }
    .btn-danger { background: #fef2f2; border: 1px solid #fca5a5; color: #b91c1c; padding: 6px 12px; border-radius: 6px; cursor: pointer; font-size: 12px; display: inline-flex; align-items: center; gap: 4px; border: none; }
    .btn-danger:hover { background: #fee2e2; }
    .btn-edit { background: white; border: 1px solid #cbd5e1; color: #4f46e5; padding: 6px 12px; border-radius: 6px; cursor: pointer; font-size: 12px; text-decoration: none; display: inline-flex; align-items: center; gap: 4px; }
    .btn-edit:hover { border-color: #4f46e5; }

    @keyframes modalPop {
        from { transform: scale(0.95); opacity: 0; }
        to { transform: scale(1); opacity: 1; }
    }
</style>
@endpush

@section('content')
    <div class="action-row-header">
        <div>
            <h2 style="font-size: 24px; font-weight: 800; color: #1e293b; letter-spacing: -0.5px;">Academic Degree Programs</h2>
            <p style="color: #64748b; font-size: 14px; margin: 10px 0;">Configure curriculum metrics and available student tracks</p>
        </div>
        <button onclick="openAddModal()" class="action-btn">
            <i class="fa-solid fa-plus"></i> Add Academic Degree Program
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
                    <th>Code</th>
                    <th>Program Particulars</th>
                    <th style="text-align: center;">Total Credits</th>
                    <th>PRICE</th> 
                    <th style="text-align: center;">Launch Date</th>
                    <th style="text-align: center;">Status</th>
                    <th style="text-align: right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($programs as $program)
                    <tr>
                        <td style="font-family: monospace; font-weight: 700; color: #4f46e5;">
                            {{ $program->code }}
                        </td>
                        <td>
                            <div style="font-weight: 600; color: #1e293b;">{{ $program->name }}</div>
                            @if($program->description)
                                <div style="font-size: 12px; color: #64748b; margin-top: 2px;">{{ Str::limit($program->description, 60) }}</div>
                            @else
                                <div style="font-size: 12px; color: #94a3b8; margin-top: 2px; font-style: italic;">No description provided.</div>
                            @endif
                        </td>
                        <td style="text-align: center; font-weight: 600; color: #475569;">
                            {{ $program->total_credits }}
                        </td>
                        <td>{{ $program->total_credits }}</td>
                        <td style="font-weight: bold; color: #10b981;">৳{{ number_format($program->price, 2) }}</td> 
                        <td>{{ $program->created_at->format('M d, Y') }}</td>
                        <td style="text-align: center; color: #64748b; font-size: 13px;">
                            {{ $program->created_at->format('M d, Y') }}
                        </td>
                        <td style="text-align: center;">
                            <span class="status-pill {{ $program->is_offered ? 'active' : 'inactive' }}">
                                {{ $program->is_offered ? 'Active' : 'Suspended' }}
                            </span>
                        </td>
                        <td style="text-align: right;">
                            <div style="display: inline-flex; gap: 6px; justify-content: flex-end;">
                                <button type="button" class="btn-edit" onclick="openEditModal({
                                    id: '{{ $program->id }}',
                                    name: '{{ addslashes($program->name) }}',
                                    code: '{{ $program->code }}',
                                    total_credits: '{{ $program->total_credits }}',
                                    description: '{{ addslashes($program->description) }}',
                                    is_offered: {{ $program->is_offered ? 1 : 0 }}
                                })">
                                    <i class="fa-solid fa-pen-to-square"></i> Edit
                                </button>
                                
                                <form action="{{ route('admin.academics.programs.destroy', $program->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this program?');" style="margin: 0;">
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
                        <td colspan="6" style="text-align: center; padding: 24px; color: #94a3b8; font-size: 13px;">
                            No curriculum profiles initialized.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- ADD PROGRAM MODAL -->
    <div id="addProgramModal" class="modal-overlay">
        <div class="modal-card">
            <div class="modal-header">
                <h3 style="margin: 0; font-size: 16px; font-weight: 800;">Add Academic Program</h3>
                <span onclick="closeAddModal()" style="cursor: pointer; color: #94a3b8;"><i class="fa-solid fa-xmark"></i></span>
            </div>
            <form action="{{ route('admin.academics.programs.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label>Program / Track Name</label>
                        <input type="text" name="name" class="form-input" placeholder="e.g., B.Sc. in Computer Science" required>
                    </div>
                    <div style="display: flex; gap: 12px; margin-bottom: 16px;">
                        <div class="form-group" style="flex: 1; margin-bottom: 0;">
                            <label>Code Identifier</label>
                            <input type="text" name="code" class="form-input" placeholder="e.g., BSCS" required>
                        </div>
                        <div class="form-group" style="flex: 1; margin-bottom: 0;">
                            <label>Total Credits</label>
                            <input type="number" name="total_credits" class="form-input" value="120" min="1" required>
                        </div>
                    </div>
                     <div class="form-group">
                            <label>COURSE PRICE (BDT)</label>
                            <input type="number" name="price" id="edit_price" class="form-input" step="0.01" min="0" required class="form-input" placeholder="e.g., 45000">
                        </div>
                    <div class="form-group">
                        <label>Description</label>
                        <textarea name="description" class="form-input" placeholder="Describe the curriculum track particulars..."></textarea>
                    </div>
                    <div class="form-group" style="margin-bottom: 0;">
                        <label>Initial Lifecycle Status</label>
                        <select name="is_offered" class="form-input" required>
                            <option value="1" selected>Active / Offered</option>
                            <option value="0">Suspended / Not Offered</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" onclick="closeAddModal()" class="btn-neutral">Cancel</button>
                    <button type="submit" class="action-btn">Initialize Program</button>
                </div>
            </form>
        </div>
    </div>

    <!-- EDIT PROGRAM MODAL -->
    <div id="editProgramModal" class="modal-overlay">
        <div class="modal-card">
            <div class="modal-header">
                <h3 style="margin: 0; font-size: 16px; font-weight: 800;">Edit Academic Program</h3>
                <span onclick="closeEditModal()" style="cursor: pointer; color: #94a3b8;"><i class="fa-solid fa-xmark"></i></span>
            </div>
            <form id="editForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="form-group">
                        <label>Program / Track Name</label>
                        <input type="text" name="name" id="edit_name" class="form-input" required>
                    </div>
                    <div style="display: flex; gap: 12px; margin-bottom: 16px;">
                        <div class="form-group" style="flex: 1; margin-bottom: 0;">
                            <label>Code Identifier</label>
                            <input type="text" name="code" id="edit_code" class="form-input" required>
                        </div>
                        <div class="form-group" style="flex: 1; margin-bottom: 0;">
                            <label>Total Credits</label>
                            <input type="number" name="total_credits" id="edit_total_credits" class="form-input" required>
                        </div>
                    </div>
                     <div class="form-group">
                            <label>COURSE PRICE (BDT)</label>
                            <input type="number" name="price" id="edit_price" class="form-input" step="0.01" min="0" required class="form-input" placeholder="e.g., 45000">
                        </div>
                    <div class="form-group">
                        <label>Description</label>
                        <textarea name="description" id="edit_description" class="form-input"></textarea>
                    </div>
                    <div class="form-group" style="margin-bottom: 0;">
                        <label>Track Lifecycle Status</label>
                        <select name="is_offered" id="edit_is_offered" class="form-input" required>
                            <option value="1">Active / Offered</option>
                            <option value="0">Suspended / Not Offered</option>
                        </select>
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
            document.getElementById('addProgramModal').style.display = 'flex';
        }
        function closeAddModal() {
            document.getElementById('addProgramModal').style.display = 'none';
        }
        function openEditModal(program) {
            document.getElementById('edit_name').value = program.name;
            document.getElementById('edit_code').value = program.code;
            document.getElementById('edit_price').value = program.price;
            document.getElementById('edit_total_credits').value = program.total_credits;
            document.getElementById('edit_description').value = program.description || '';
            document.getElementById('edit_is_offered').value = program.is_offered;
            document.getElementById('editForm').action = `/admin/academics/programs/${program.id}`;
            document.getElementById('editProgramModal').style.display = 'flex';
        }
        function closeEditModal() {
            document.getElementById('editProgramModal').style.display = 'none';
        }
    </script>
@endsection