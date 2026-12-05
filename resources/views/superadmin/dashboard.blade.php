@extends('layouts.admin')

@section('title', 'Global Overview Workspace')

@push('styles')
<style>
    /* Clean Top Layout Grid Configuration */
    .dashboard-layout-grid { display: grid; grid-template-columns: 1.6fr 1.1fr; gap: 32px; margin-bottom: 32px; align-items: start; }
    
    .card { background: var(--card-bg); border-radius: 20px; padding: 32px; border: 1px solid var(--border-smooth); box-shadow: var(--shadow-sm); transition: box-shadow 0.3s; }
    .card:hover { box-shadow: var(--shadow-md); }
    
    .card-title-combo { margin-bottom: 24px; }
    .card-title-combo h3 { font-size: 18px; font-weight: 700; color: var(--text-main); letter-spacing: -0.3px; }
    .card-title-combo p { font-size: 13px; color: var(--text-muted); margin-top: 4px; }

    /* Performance Metric Cards */
    .metric-stack { display: flex; flex-direction: column; gap: 20px; }
    .mini-metric-card { background: #ffffff; border: 1px solid var(--border-smooth); border-radius: 16px; padding: 24px; display: flex; justify-content: space-between; align-items: center; position: relative; overflow: hidden; }
    .metric-data-block p { font-size: 13px; color: var(--text-muted); font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; }
    .metric-data-block h4 { font-size: 28px; font-weight: 800; color: var(--text-main); margin-top: 6px; letter-spacing: -0.5px; }
    .metric-badge { display: inline-flex; align-items: center; gap: 4px; font-size: 12px; font-weight: 700; padding: 6px 12px; border-radius: 30px; margin-top: 12px; }
    .metric-badge.green { background: #f0fdf4; color: #16a34a; }
    .metric-icon-box { width: 54px; height: 54px; border-radius: 14px; display: flex; align-items: center; justify-content: center; font-size: 20px; }
    .metric-icon-box.purple { background: #f5f3ff; color: #7c3aed; }
    .metric-icon-box.emerald { background: #ecfdf5; color: #059669; }

    /* Full-Width Institutional Table Section */
    .table-container-card { padding: 0; overflow: hidden; border: 1px solid var(--border-smooth); box-shadow: var(--shadow-sm); width: 100%; margin-top: 32px; }
    .table-header-wrapper { padding: 32px; display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid var(--border-smooth); }
    
    table { width: 100%; border-collapse: collapse; text-align: left; }
    th { padding: 18px 24px; font-size: 12px; color: var(--text-muted); font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; background: #fafafa; border-bottom: 1px solid var(--border-smooth); }
    td { padding: 20px 24px; font-size: 14px; border-bottom: 1px solid var(--border-smooth); color: #334155; }
    tr:last-child td { border-bottom: none; }
    tr:hover td { background: #f8fafc; }
    .tenant-profile-meta { display: flex; align-items: center; gap: 14px; }
    .tenant-avatar-box { width: 40px; height: 40px; background: #f1f5f9; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-weight: 700; color: #475569; font-size: 13px; border: 1px solid #e2e8f0; }
    
    /* Modern Status Badges */
    .status-badge-pill { display: inline-flex; align-items: center; gap: 6px; font-size: 12px; font-weight: 700; padding: 6px 14px; border-radius: 30px; }
    .status-badge-pill.active { background: #ecfdf5; color: #10b981; }
    .status-badge-pill.inactive { background: #334155; color: #f8fafc; border: 1px solid #475569; }

    /* Action Buttons Styles */
    .actions-cell-wrapper { display: flex; align-items: center; gap: 8px; justify-content: flex-end; }
    .action-icon-btn { width: 34px; height: 34px; border-radius: 10px; border: 1px solid var(--border-smooth); background: #ffffff; color: var(--text-muted); display: inline-flex; align-items: center; justify-content: center; cursor: pointer; font-size: 13px; transition: all 0.2s; text-decoration: none; padding: 0; }
    .action-icon-btn.edit-info:hover { background: var(--accent-light); color: var(--accent); border-color: rgba(79, 70, 229, 0.2); }
    .action-icon-btn.edit-status:hover { background: #fef3c7; color: #d97706; border-color: rgba(217, 119, 6, 0.2); }
    .action-icon-btn.delete-node:hover { background: #fee2e2; color: #dc2626; border-color: rgba(220, 38, 38, 0.2); }

    /* Add Institution Button Layout Rules */
    .btn-add-primary { background: linear-gradient(135deg, #6366f1, #4f46e5); color: white; border: none; padding: 12px 24px; border-radius: 12px; font-size: 14px; font-weight: 700; cursor: pointer; display: flex; align-items: center; gap: 8px; transition: all 0.2s; box-shadow: 0 4px 12px rgba(79, 70, 229, 0.2); }
    .btn-add-primary:hover { transform: translateY(-1px); box-shadow: 0 6px 16px rgba(79, 70, 229, 0.3); }

    /* Premium Modal Styles Wrapper */
    .modal-overlay { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(15, 23, 42, 0.6); backdrop-filter: blur(4px); display: flex; align-items: center; justify-content: center; z-index: 9999; opacity: 0; pointer-events: none; transition: opacity 0.3s ease; }
    .modal-overlay.active { opacity: 1; pointer-events: auto; }
    .modal-window { background: #0f172a; color: white; width: 500px; border-radius: 24px; padding: 36px; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25); transform: scale(0.95); transition: transform 0.3s ease; border: 1px solid rgba(255, 255, 255, 0.1); }
    .modal-overlay.active .modal-window { transform: scale(1); }
    
    .modal-header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 24px; }
    .modal-close-btn { background: rgba(255, 255, 255, 0.05); border: none; color: #94a3b8; width: 32px; height: 32px; border-radius: 50%; display: flex; align-items: center; justify-content: center; cursor: pointer; transition: all 0.2s; }
    .modal-close-btn:hover { background: rgba(255, 255, 255, 0.1); color: white; }

    .form-vertical-stack { display: flex; flex-direction: column; gap: 18px; }
    .input-wrapper { display: flex; flex-direction: column; gap: 6px; }
    .input-wrapper label { font-size: 12px; font-weight: 700; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.5px; }
    .input-wrapper input { padding: 14px 16px; background: rgba(255, 255, 255, 0.05); border: 1px solid rgba(255, 255, 255, 0.1); border-radius: 12px; font-size: 14px; color: #ffffff; outline: none; transition: all 0.2s; }
    .input-wrapper input:focus { border-color: #6366f1; background: rgba(255, 255, 255, 0.08); box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.25); }
    .btn-action-trigger { background: linear-gradient(135deg, #6366f1, #4f46e5); color: #ffffff; border: none; padding: 14px 24px; border-radius: 12px; font-size: 14px; font-weight: 700; cursor: pointer; transition: all 0.2s; display: flex; align-items: center; justify-content: center; gap: 8px; margin-top: 8px; }
</style>
@endpush

@section('content')
    @if(session('success'))
        <div class="toast-alert-banner" role="alert">
            <i class="fa-solid fa-circle-check" style="font-size: 18px; color: #22c55e;"></i>
            <span>{{ e(session('success')) }}</span>
        </div>
    @endif

    <!-- Top Row Analysis Section -->
    <div class="dashboard-layout-grid">
        <div class="card" style="height: 100%; display: flex; flex-direction: column;">
            <div class="card-title-combo">
                <h3>Platform Infrastructure Matrix</h3>
                <p>Global seat activations and processing loads monitor metric</p>
            </div>
            <div style="flex: 1; min-height: 250px; position: relative;">
                <canvas id="canvasTrendVisualization"></canvas>
            </div>
        </div>

        <div class="metric-stack">
    <!-- Existing Mini Metric Card 1 -->
    <div class="mini-metric-card">
        <div class="metric-data-block">
            <p>Total Managed Ecosystems</p>
            <h4>{{ $schools->count() }}</h4>
            <span class="metric-badge green">
                <i class="fa-solid fa-arrow-trend-up"></i> +15% This Month
            </span>
        </div>
        <div class="metric-icon-box purple">
            <i class="fa-solid fa-server"></i>
        </div>
    </div>

    <!-- Existing Mini Metric Card 2 -->
    <div class="mini-metric-card">
        <div class="metric-data-block">
            <p>Estimated Ecosystem MRR</p>
            <h4>${{ number_format($schools->count() * 249, 2) }}</h4>
            <span class="metric-badge green">
                <i class="fa-solid fa-arrow-trend-up"></i> Tier-1 Active Basis
            </span>
        </div>
        <div class="metric-icon-box emerald">
            <i class="fa-solid fa-chart-line"></i>
        </div>
    </div>

    <!-- NEW: Dynamic Streaming Operational Audit Ledger Log component box layout frame -->
    <div class="card" style="padding: 24px; border-radius: 16px; background: #ffffff; border: 1px solid var(--border-smooth); flex: 1; display: flex; flex-direction: column; max-height: 240px; overflow-y: auto;">
        <div style="margin-bottom: 14px; display: flex; justify-content: space-between; align-items: center;">
            <h4 style="font-size: 14px; font-weight: 700; color: var(--text-main); text-transform: uppercase; letter-spacing: 0.5px;">Live Audit Trail</h4>
            <i class="fa-solid fa-fingerprint" style="color: var(--text-muted); font-size: 16px;"></i>
        </div>
       <div style="display: flex; flex-direction: column; gap: 12px; font-size: 13px;">
    @forelse($logs as $log)
        <div style="border-left: 3px solid {{ $log->action === 'created' ? '#22c55e' : ($log->action === 'deleted' ? '#ef4444' : '#f59e0b') }}; padding-left: 10px; padding-top: 2px; padding-bottom: 2px;">
            <div style="display: flex; justify-content: space-between; font-weight: 600; color: var(--text-main);">
                <span>{!! $log->target_node !!} ({{ $log->action }})</span>
                <span style="font-size: 11px; color: var(--text-muted); font-weight: 500;">{{ $log->created_at->diffForHumans() }}</span>
            </div>
            <p style="color: var(--text-muted); font-size: 12px; margin-top: 2px; line-height: 1.4;">{!! $log->details !!}</p>
        </div>
    @empty
        <p style="color: var(--text-muted); text-align: center; padding: 20px 0;">No system logs dispatched yet.</p>
    @endforelse
</div>
    </div>
</div>
    </div>

    <!-- Full Width Managed Table Infrastructure Layer -->
    <div class="card table-container-card">
        <div class="table-header-wrapper">
            <div>
                <h3 style="font-size: 18px; font-weight: 700; color: var(--text-main);">Active Infrastructure Nodes</h3>
                <p style="font-size: 13px; color: var(--text-muted); margin-top: 4px;">Complete architectural database matrix listings</p>
            </div>
            <button class="btn-add-primary" id="openProvisionModalBtn">
                <i class="fa-solid fa-circle-plus"></i>
                <span>Add Institution</span>
            </button>
        </div>
        
        <div style="overflow-x: auto;">
            <table>
                <thead>
                    <tr>
                        <th style="padding-left: 32px; width: 90px;">Node ID</th>
                        <th>Target Institution</th>
                        <th>Routing Domain</th>
                        <th>Status Matrix</th>
                        <th style="text-align: right; padding-right: 32px; width: 160px;">Management Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($schools as $school)
                        <tr>
                            <td style="padding-left: 32px; font-weight: 700; color: var(--text-muted);">
                                #{{ sprintf('%03d', $school->id) }}
                            </td>
                            <td>
                                <div class="tenant-profile-meta">
                                    <div class="tenant-avatar-box">
                                        {{ e(substr($school->name, 0, 2)) }}
                                    </div>
                                    <span style="font-weight: 700; color: var(--text-main);">{{ e($school->name) }}</span>
                                </div>
                            </td>
                            <td style="font-family: monospace; font-size: 13px; color: #475569; font-weight: 500;">
                                {{ e($school->domain ?? 'system.routing.fallback') }}
                            </td>
                            <td>
                                @if($school->status === 'active')
                                    <span class="status-badge-pill active">
                                        <i class="fa-solid fa-circle-check"></i> Active
                                    </span>
                                @else
                                    <span class="status-badge-pill inactive">
                                        <i class="fa-solid fa-circle-minus"></i> Deactivated
                                    </span>
                                @endif
                            </td>
                            <td style="padding-right: 32px;">
                                <div class="actions-cell-wrapper">
                                    <!-- Dynamic Edit Trigger Button -->
                                    <button class="action-icon-btn edit-info edit-node-trigger" 
                                            data-id="{{ $school->id }}" 
                                            data-name="{{ e($school->name) }}" 
                                            data-domain="{{ e($school->domain) }}"
                                            data-status="{{ $school->status }}"
                                            title="Edit Institution Info">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </button>

                                    <!-- Quick Status Toggle Form targeting /schools -->
                                    <form action="/superadmin/schools/{{ $school->id }}" method="POST" style="display: inline;">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="name" value="{{ $school->name }}">
                                        <input type="hidden" name="domain" value="{{ $school->domain }}">
                                        <input type="hidden" name="status" value="{{ $school->status === 'active' ? 'inactive' : 'active' }}">
                                        <button type="submit" class="action-icon-btn edit-status" title="Toggle Node Status">
                                            <i class="fa-solid {{ $school->status === 'active' ? 'fa-toggle-on' : 'fa-toggle-off' }}" style="{{ $school->status === 'active' ? 'color: #4f46e5;' : 'color: var(--text-muted);' }}"></i>
                                        </button>
                                    </form>

                                    <!-- Delete Node Option targeting /schools -->
                                    <form action="/superadmin/schools/{{ $school->id }}" method="POST" onsubmit="return confirm('Are you sure you want to permanently delete this infrastructure node?');" style="display: inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="action-icon-btn delete-node" title="Terminate Node Instance">
                                            <i class="fa-solid fa-trash-can"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="text-align: center; padding: 48px; color: var(--text-muted); font-weight: 500;">
                                No active instances initialized yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pop-up Dynamic Edit Overlay Frame -->
    <div class="modal-overlay" id="editModalOverlay">
        <div class="modal-window">
            <div class="modal-header">
                <div class="card-title-combo" style="margin-bottom: 0;">
                    <h3 style="color: #ffffff;">Update Workspace Node</h3>
                    <p style="color: #94a3b8;">Modify current architectural configurations</p>
                </div>
                <button class="modal-close-btn" id="closeEditModalBtn">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
            
            <form id="editNodeForm" method="POST" class="form-vertical-stack">
                @csrf
                @method('PUT')
                <div class="input-wrapper">
                    <label for="edit_name">Institution Corporate Brand Name</label>
                    <input type="text" id="edit_name" name="name" required>
                </div>
                <div class="input-wrapper">
                    <label for="edit_domain">Dedicated Mapping Domain</label>
                    <input type="text" id="edit_domain" name="domain">
                </div>
                <div class="input-wrapper">
                    <label for="edit_status">Ecosystem Status Lifecycle</label>
                    <select id="edit_status" name="status" style="padding: 14px 16px; background: rgba(255, 255, 255, 0.05); border: 1px solid rgba(255, 255, 255, 0.1); border-radius: 12px; font-size: 14px; color: #ffffff; outline: none;">
                        <option value="active" style="color: #0f172a;">Active</option>
                        <option value="inactive" style="color: #0f172a;">Inactive</option>
                    </select>
                </div>
                <button type="submit" class="btn-action-trigger">
                    <i class="fa-solid fa-square-check"></i>
                    <span>Save Changes</span>
                </button>
            </form>
        </div>
    </div>

    <!-- Pop-up Dynamic Provisioning Overlay Frame -->
    <div class="modal-overlay" id="provisionModalOverlay">
        <div class="modal-window">
            <div class="modal-header">
                <div class="card-title-combo" style="margin-bottom: 0;">
                    <h3 style="color: #ffffff;">Provision Workspace Node</h3>
                    <p style="color: #94a3b8;">Deploy a new isolated architectural institution database</p>
                </div>
                <button class="modal-close-btn" id="closeProvisionModalBtn">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
            
            <form action="/superadmin/schools" method="POST" class="form-vertical-stack">
                @csrf
                <div class="input-wrapper">
                    <label for="name">Institution Corporate Brand Name</label>
                    <input type="text" id="name" name="name" required placeholder="e.g., Stanford High School">
                </div>
                <div class="input-wrapper">
                    <label for="domain">Dedicated Mapping Domain</label>
                    <input type="text" id="domain" name="domain" placeholder="e.g., stanford.edu">
                </div>
                <button type="submit" class="btn-action-trigger">
                    <i class="fa-solid fa-cubes"></i>
                    <span>Initialize Infrastructure</span>
                </button>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    window.addEventListener('load', function () {
        const targetCanvas = document.getElementById('canvasTrendVisualization');
        if (!targetCanvas) {
            console.warn("Chart element container missing from DOM.");
            return;
        }

        try {
            const ctx = targetCanvas.getContext('2d');
            const visualGradientLineFill = ctx.createLinearGradient(0, 0, 0, 200);
            visualGradientLineFill.addColorStop(0, 'rgba(99, 102, 241, 0.18)');
            visualGradientLineFill.addColorStop(1, 'rgba(99, 102, 241, 0.0)');

            new Chart(ctx, {
				    type: 'line',
				    data: {
				        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
				        datasets: [{
				            label: 'System Nodes Deployed',
				            // Injecting the live array directly from Laravel controller variables securely
				            data: @json($chartData),
				            borderColor: '#4f46e5',
				            borderWidth: 3.5,
				            pointBackgroundColor: '#ffffff',
				            pointBorderColor: '#4f46e5',
				            pointBorderWidth: 2,
				            pointRadius: 4,
				            pointHoverRadius: 6,
				            fill: true,
				            backgroundColor: visualGradientLineFill,
				            tension: 0.38
				        }]
				    },
				    options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        x: {
                            grid: { display: false },
                            ticks: { font: { family: 'Plus Jakarta Sans', size: 11, weight: 600 }, color: '#94a3b8' },
                            border: { display: false }
                        },
                        y: {
                            grid: { color: '#f1f5f9', drawTicks: false },
                            ticks: { font: { family: 'Plus Jakarta Sans', size: 11, weight: 600 }, color: '#94a3b8', padding: 10 },
                            border: { display: false }
                        }
                    }
                }
            });
        } catch (error) {
            console.error("Chart Asset Exception Handled Safely:", error);
        }

        // --- Provision Modal Logic ---
        const provisionModalOverlay = document.getElementById('provisionModalOverlay');
        const openProvisionModalBtn = document.getElementById('openProvisionModalBtn');
        const closeProvisionModalBtn = document.getElementById('closeProvisionModalBtn');

        if (openProvisionModalBtn && provisionModalOverlay) {
            openProvisionModalBtn.addEventListener('click', () => provisionModalOverlay.classList.add('active'));
        }
        if (closeProvisionModalBtn && provisionModalOverlay) {
            closeProvisionModalBtn.addEventListener('click', () => provisionModalOverlay.classList.remove('active'));
        }

        // --- Edit Modal Logic ---
        const editModalOverlay = document.getElementById('editModalOverlay');
        const closeEditModalBtn = document.getElementById('closeEditModalBtn');
        const editForm = document.getElementById('editNodeForm');
        const editNameInput = document.getElementById('edit_name');
        const editDomainInput = document.getElementById('edit_domain');
        const editStatusSelect = document.getElementById('edit_status');

        document.querySelectorAll('.edit-node-trigger').forEach(button => {
            button.addEventListener('click', function() {
                const id = this.getAttribute('data-id');
                const name = this.getAttribute('data-name');
                const domain = this.getAttribute('data-domain');
                const status = this.getAttribute('data-status');

                // Reverted back to schools matching routes/superadmin.php definitions
                editForm.action = `/superadmin/schools/${id}`;
                editNameInput.value = name;
                editDomainInput.value = domain || '';
                editStatusSelect.value = status;

                editModalOverlay.classList.add('active');
            });
        });

        if (closeEditModalBtn && editModalOverlay) {
            closeEditModalBtn.addEventListener('click', () => editModalOverlay.classList.remove('active'));
        }

        // --- Global Outside Window Click Interceptors ---
        window.addEventListener('click', (e) => {
            if (e.target === provisionModalOverlay) {
                provisionModalOverlay.classList.remove('active');
            }
            if (e.target === editModalOverlay) {
                editModalOverlay.classList.remove('active');
            }
        });
    });
</script>
@endpush