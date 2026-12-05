@extends('layouts.admin')

@section('title', 'Manage Managed Ecosystems')

@section('content')
<div style="max-width: 1200px; margin: 0 auto;">
    
    <!-- Top Structural Header Control Panel -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 32px;">
        <div>
            <h2 style="font-size: 24px; font-weight: 800; color: var(--text-main); letter-spacing: -0.5px; margin: 0 0 4px 0;">Institutions Directory</h2>
            <p style="font-size: 14px; color: var(--text-muted); margin: 0;">Configure, audit, and provision dynamic isolated database schemas across tenant environments.</p>
        </div>
        
        <!-- Trigger button -->
        <button onclick="document.getElementById('createSchoolModal').style.display = 'flex'" style="background: #4f46e5; color: #ffffff; padding: 10px 20px; font-size: 14px; font-weight: 600; border-radius: 8px; border: none; cursor: pointer; display: flex; align-items: center; gap: 8px; box-shadow: 0 1px 2px rgba(0,0,0,0.05);">
            <i class="fa-solid fa-circle-plus"></i> Provision Institution
        </button>
    </div>

    <!-- Feedback Banners -->
    @if(session('success'))
        <div style="background-color: #f0fdf4; border-left: 4px solid #22c55e; padding: 16px; border-radius: 8px; margin-bottom: 24px; color: #166534; font-weight: 500; font-size: 14px;">
            {{ session('success') }}
        </div>
    @endif

    <!-- Validation Error Banners -->
    @if($errors->any())
        <div style="background-color: #fef2f2; border-left: 4px solid #ef4444; padding: 16px; border-radius: 8px; margin-bottom: 24px; color: #991b1b; font-weight: 500; font-size: 14px;">
            <ul style="margin: 0; padding-left: 20px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Search Filters -->
    <div style="background: var(--card-bg); border: 1px solid var(--border-smooth); border-radius: 12px; padding: 16px; margin-bottom: 24px;">
        <form action="{{ route('superadmin.schools.index') }}" method="GET" style="display: flex; gap: 12px;">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Filter clusters by name or domain mapping..." style="flex: 1; padding: 10px 14px; font-size: 14px; border-radius: 8px; border: 1px solid var(--border-smooth); color: var(--text-main); background: transparent; outline: none;">
            <button type="submit" style="background: #f3f4f6; color: #1f2937; padding: 10px 18px; font-size: 14px; font-weight: 600; border-radius: 8px; border: 1px solid #e5e7eb; cursor: pointer;">
                Filter
            </button>
            @if(request('search'))
                <a href="{{ route('superadmin.schools.index') }}" style="background: transparent; color: #6b7280; padding: 10px 14px; font-size: 14px; display: flex; align-items: center; text-decoration: none;">Clear</a>
            @endif
        </form>
    </div>

    <!-- Main Core Workspace Directory Grid Table -->
    <div style="background: var(--card-bg); border: 1px solid var(--border-smooth); border-radius: 20px; box-shadow: var(--shadow-sm); overflow: hidden;">
        <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 14px;">
            <thead>
                <tr style="background: #fafafa; border-bottom: 1px solid var(--border-smooth); color: var(--text-muted); font-weight: 600;">
                    <th style="padding: 16px 24px;">Institution Context</th>
                    <th style="padding: 16px 24px;">Domain Mapping</th>
                    <th style="padding: 16px 24px;">Operational Status</th>
                    <th style="padding: 16px 24px;">Provisioned At</th>
                    <th style="padding: 16px 24px; text-align: right;">Action Architecture</th>
                </tr>
            </thead>
            <tbody>
                @forelse($schools as $school)
                    <tr style="border-bottom: 1px solid var(--border-smooth); color: var(--text-main);">
                        <td style="padding: 16px 24px; font-weight: 600;">{{ $school->name }}</td>
                        <td style="padding: 16px 24px; font-family: monospace;">
                            @if($school->domain)
                                <a href="http://{{ $school->domain }}" target="_blank" style="color: #4f46e5; text-decoration: none; display: inline-flex; align-items: center; gap: 4px;" title="Visit Tenant Live Site">
                                    {{ $school->domain }} <i class="fa-solid fa-arrow-up-right-from-square" style="font-size: 11px;"></i>
                                </a>
                            @else
                                <span style="color: var(--text-muted);">no-custom-domain.platform.local</span>
                            @endif
                        </td>
                        <td style="padding: 16px 24px;">
                            @if($school->status === 'active')
                                <span style="background: #f0fdf4; color: #166534; padding: 4px 10px; font-size: 12px; font-weight: 600; border-radius: 12px; display: inline-flex; align-items: center; gap: 4px;">
                                    <span style="width: 6px; height: 6px; background: #22c55e; border-radius: 50%;"></span> Active Cluster
                                </span>
                            @else
                                <span style="background: #fef2f2; color: #991b1b; padding: 4px 10px; font-size: 12px; font-weight: 600; border-radius: 12px; display: inline-flex; align-items: center; gap: 4px;">
                                    <span style="width: 6px; height: 6px; background: #ef4444; border-radius: 50%;"></span> Suspended
                                </span>
                            @endif
                        </td>
                        <td style="padding: 16px 24px; color: var(--text-muted);">
                            {{ $school->created_at->format('M d, Y') }}
                        </td>
                        <td style="padding: 16px 24px; text-align: right; display: flex; justify-content: flex-end; align-items: center; gap: 8px;">
                            <!-- Edit Layout Trigger Pin -->
                            <button onclick="openEditModal('{{ $school->id }}', '{{ addslashes($school->name) }}', '{{ $school->domain }}', '{{ $school->status }}')" style="background: transparent; border: 1px solid var(--border-smooth); padding: 6px 12px; font-size: 13px; border-radius: 6px; color: var(--text-main); cursor: pointer; font-weight: 500; height: 32px; display: inline-flex; align-items: center;">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </button>

                            <!-- Delete Action Infrastructure Form -->
                            <form action="{{ route('superadmin.schools.destroy', $school->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to permanently de-provision this institution cluster node?');" style="margin: 0; display: inline-block;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" style="background: transparent; border: 1px solid #fca5a5; padding: 6px 10px; font-size: 13px; border-radius: 6px; color: #ef4444; cursor: pointer; height: 32px; display: inline-flex; align-items: center; justify-content: center;" title="De-provision Workspace Node">
                                    <i class="fa-solid fa-trash-can"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="padding: 48px; text-align: center; color: var(--text-muted);">
                            No active tenant deployment nodes found matching criteria.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        
        <!-- Pagination Nav Footprint -->
        @if($schools->hasPages())
            <div style="padding: 16px 24px; background: #fafafa; border-top: 1px solid var(--border-smooth);">
                {{ $schools->links() }}
            </div>
        @endif
    </div>
</div>

<!-- Provision Workspace Node Modal -->
<div id="createSchoolModal" style="display: none; position: fixed; inset: 0; background: rgba(15, 23, 42, 0.6); backdrop-filter: blur(4px); justify-content: center; align-items: center; z-index: 9999; padding: 16px;">
    <div style="background: #111827; width: 100%; max-width: 500px; border-radius: 20px; border: 1px solid #1f2937; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25); overflow: hidden; animation: modalFadeIn 0.2s ease-out;">
        
        <!-- Modal Header -->
        <div style="padding: 24px; border-bottom: 1px solid #1f2937; display: flex; justify-content: space-between; align-items: center;">
            <div>
                <h3 style="font-size: 18px; font-weight: 700; color: #ffffff; margin: 0 0 4px 0;">Provision Workspace Node</h3>
                <p style="font-size: 13px; color: #9ca3af; margin: 0;">Deploy a new isolated architectural institution database</p>
            </div>
            <button onclick="document.getElementById('createSchoolModal').style.display = 'none'" style="background: #1f2937; border: none; color: #9ca3af; width: 32px; height: 32px; border-radius: 50%; display: flex; align-items: center; justify-content: center; cursor: pointer; transition: color 0.2s;">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <!-- Modal Form Body -->
        <form id="createSchoolForm" action="{{ route('superadmin.schools.store') }}" method="POST" style="margin: 0;">
            @csrf
            <div style="padding: 24px; display: flex; flex-direction: column; gap: 20px;">
                
                <!-- Input field: Name -->
                <div>
                    <label style="font-size: 12px; font-weight: 600; color: #9ca3af; text-transform: uppercase; letter-spacing: 0.5px; display: block; margin-bottom: 8px;">Institution Corporate Brand Name</label>
                    <input type="text" name="name" required placeholder="e.g., Stanford High School" style="width: 100%; padding: 12px 16px; font-size: 14px; border-radius: 8px; border: 1px solid #374151; color: #ffffff; background: #1f2937; outline: none; box-sizing: border-box;">
                </div>

                <!-- Input field: Domain -->
                <div>
                    <label style="font-size: 12px; font-weight: 600; color: #9ca3af; text-transform: uppercase; letter-spacing: 0.5px; display: block; margin-bottom: 8px;">Dedicated Mapping Domain</label>
                    <input type="text" name="domain" placeholder="e.g., stanford.edu" style="width: 100%; padding: 12px 16px; font-size: 14px; border-radius: 8px; border: 1px solid #374151; color: #ffffff; background: #1f2937; outline: none; box-sizing: border-box;">
                </div>
                
            </div>

            <!-- Modal Action Footer -->
            <div style="padding: 16px 24px; background: #1f2937; border-top: 1px solid #374151; display: flex; justify-content: stretch;">
                <button type="submit" style="width: 100%; background: #4f46e5; color: #ffffff; padding: 12px; font-size: 14px; font-weight: 600; border-radius: 8px; border: none; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 8px; box-shadow: 0 4px 6px -1px rgba(79, 70, 229, 0.2);">
                    <i class="fa-solid fa-cubes"></i> Initialize Infrastructure
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Dynamic Administrative Modification Modal Container -->
<div id="editSchoolModal" style="display: none; position: fixed; inset: 0; background: rgba(15, 23, 42, 0.6); backdrop-filter: blur(4px); justify-content: center; align-items: center; z-index: 9999; padding: 16px;">
    <div style="background: #111827; width: 100%; max-width: 500px; border-radius: 20px; border: 1px solid #1f2937; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25); overflow: hidden; animation: modalFadeIn 0.2s ease-out;">
        
        <!-- Modal Header -->
        <div style="padding: 24px; border-bottom: 1px solid #1f2937; display: flex; justify-content: space-between; align-items: center;">
            <div>
                <h3 style="font-size: 18px; font-weight: 700; color: #ffffff; margin: 0 0 4px 0;">Modify Workspace Node</h3>
                <p style="font-size: 13px; color: #9ca3af; margin: 0;">Update operational credentials and mapping states</p>
            </div>
            <button onclick="document.getElementById('editSchoolModal').style.display = 'none'" style="background: #1f2937; border: none; color: #9ca3af; width: 32px; height: 32px; border-radius: 50%; display: flex; align-items: center; justify-content: center; cursor: pointer; transition: color 0.2s;">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <!-- Modal Form Body -->
        <form id="editSchoolForm" method="POST" style="margin: 0;">
            @csrf
            @method('PUT')
            <div style="padding: 24px; display: flex; flex-direction: column; gap: 20px;">
                
                <!-- Input field: Edit Name -->
                <div>
                    <label style="font-size: 12px; font-weight: 600; color: #9ca3af; text-transform: uppercase; letter-spacing: 0.5px; display: block; margin-bottom: 8px;">Institution Corporate Brand Name</label>
                    <input type="text" id="edit_name" name="name" required style="width: 100%; padding: 12px 16px; font-size: 14px; border-radius: 8px; border: 1px solid #374151; color: #ffffff; background: #1f2937; outline: none; box-sizing: border-box;">
                </div>

                <!-- Input field: Edit Domain -->
                <div>
                    <label style="font-size: 12px; font-weight: 600; color: #9ca3af; text-transform: uppercase; letter-spacing: 0.5px; display: block; margin-bottom: 8px;">Dedicated Mapping Domain</label>
                    <input type="text" id="edit_domain" name="domain" style="width: 100%; padding: 12px 16px; font-size: 14px; border-radius: 8px; border: 1px solid #374151; color: #ffffff; background: #1f2937; outline: none; box-sizing: border-box;">
                </div>

                <!-- Input field: Edit Status Dropdown -->
                <div>
                    <label style="font-size: 12px; font-weight: 600; color: #9ca3af; text-transform: uppercase; letter-spacing: 0.5px; display: block; margin-bottom: 8px;">Operational Lifecycle Status</label>
                    <select id="edit_status" name="status" style="width: 100%; padding: 12px 16px; font-size: 14px; border-radius: 8px; border: 1px solid #374151; color: #ffffff; background: #1f2937; outline: none; box-sizing: border-box; cursor: pointer;">
                        <option value="active">Active Cluster</option>
                        <option value="inactive">Suspended</option>
                    </select>
                </div>
                
            </div>

            <!-- Modal Action Footer -->
            <div style="padding: 16px 24px; background: #1f2937; border-top: 1px solid #374151; display: flex; justify-content: stretch;">
                <button type="submit" style="width: 100%; background: #4f46e5; color: #ffffff; padding: 12px; font-size: 14px; font-weight: 600; border-radius: 8px; border: none; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 8px; box-shadow: 0 4px 6px -1px rgba(79, 70, 229, 0.2);">
                    <i class="fa-solid fa-square-check"></i> Commit Architecture State
                </button>
            </div>
        </form>
    </div>
</div>

<style>
    @keyframes modalFadeIn {
        from { opacity: 0; transform: scale(0.95); }
        to { opacity: 1; transform: scale(1); }
    }
</style>

<!-- Functional JavaScript State Management Mapping Execution Engine -->
<script>
    function openEditModal(id, name, domain, status) {
        // Construct dynamic architecture update route target
        const form = document.getElementById('editSchoolForm');
        form.action = `/superadmin/schools/${id}`;

        // Inject configuration variables directly into elements
        document.getElementById('edit_name').value = name;
        document.getElementById('edit_domain').value = domain || '';
        document.getElementById('edit_status').value = status;

        // Toggle visibility array layout representation layer
        document.getElementById('editSchoolModal').style.display = 'flex';
    }

    // Close modals when clicking outside the modal content box
    window.onclick = function(event) {
        const createModal = document.getElementById('createSchoolModal');
        const editModal = document.getElementById('editSchoolModal');
        
        if (event.target === createModal) {
            createModal.style.display = 'none';
        }
        if (event.target === editModal) {
            editModal.style.display = 'none';
        }
    }

    // Prevent Double Submissions & Provide Visual Loading Feedback
    document.getElementById('createSchoolForm').addEventListener('submit', function() {
        const btn = this.querySelector('button[type="submit"]');
        btn.disabled = true;
        btn.style.opacity = '0.7';
        btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Initializing...';
    });

    document.getElementById('editSchoolForm').addEventListener('submit', function() {
        const btn = this.querySelector('button[type="submit"]');
        btn.disabled = true;
        btn.style.opacity = '0.7';
        btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Committing Changes...';
    });
</script>
@endsection