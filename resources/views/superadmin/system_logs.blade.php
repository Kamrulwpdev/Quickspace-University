@extends('layouts.admin')

@section('title', 'System Security Audit Trail Logs')

@push('styles')
<style>

    .filter-panel-card { background: var(--card-bg); border-radius: 16px; padding: 24px; border: 1px solid var(--border-smooth); box-shadow: var(--shadow-sm); margin-bottom: 24px; }
    .filter-grid-wrapper { display: grid; grid-template-columns: 2fr 1fr auto; gap: 16px; align-items: end; }
    
    .form-control-input { padding: 12px 16px; border: 1px solid var(--border-smooth); border-radius: 10px; font-size: 14px; color: var(--text-main); outline: none; width: 100%; transition: all 0.2s; background: #ffffff; }
    .form-control-input:focus { border-color: #4f46e5; box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.15); }
    
    .btn-filter-action { background: #4f46e5; color: white; border: none; padding: 12px 24px; border-radius: 10px; font-size: 14px; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; gap: 8px; transition: all 0.2s; height: 46px; }
    .btn-filter-action:hover { background: #4338ca; }
    .btn-clear-action { background: #f1f5f9; color: #475569; border: 1px solid var(--border-smooth); padding: 12px 18px; border-radius: 10px; font-size: 14px; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; height: 46px; }

    .table-container-card { padding: 0; overflow: hidden; border: 1px solid var(--border-smooth); box-shadow: var(--shadow-sm); width: 100%; background: var(--card-bg); border-radius: 20px; }
    table { width: 100%; border-collapse: collapse; text-align: left; }
    th { padding: 18px 24px; font-size: 12px; color: var(--text-muted); font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; background: #fafafa; border-bottom: 1px solid var(--border-smooth); }
    td { padding: 18px 24px; font-size: 14px; border-bottom: 1px solid var(--border-smooth); color: #334155; vertical-align: middle; }
    
    .action-badge { display: inline-flex; align-items: center; gap: 6px; font-size: 11px; font-weight: 700; padding: 4px 10px; border-radius: 30px; text-transform: uppercase; }
    .action-badge.created { background: #ecfdf5; color: #10b981; }
    .action-badge.updated { background: #fffbeb; color: #d97706; }
    .action-badge.status_toggled { background: #eff6ff; color: #2563eb; }
    .action-badge.deleted { background: #fef2f2; color: #dc2626; }

    .pagination-nav-wrapper { padding: 24px; display: flex; justify-content: space-between; align-items: center; border-top: 1px solid var(--border-smooth); background: #fafafa; }
    /* Clean System Pagination Nav Alignment Matrix */
    .pagination-nav-wrapper nav {
        display: flex;
        align-items: center;
        justify-content: space-between;
        width: 100%;
    }

    .pagination-nav-wrapper .pagination {
        display: flex;
        gap: 6px;
        list-style: none;
        padding: 0;
        margin: 0;
    }

    /* Target Result Index Summaries ("Showing 21 to 40...") */
    .pagination-nav-wrapper p.text-sm {
        font-size: 13px !important;
        color: var(--text-muted) !important;
        font-weight: 500;
        margin: 0;
    }

    /* Style the Action Link Controls */
    .pagination-nav-wrapper a.page-link,
    .pagination-nav-wrapper span.page-link {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 8px 16px;
        font-size: 13px;
        font-weight: 700;
        color: #475569;
        background: #ffffff;
        border: 1px solid var(--border-smooth);
        border-radius: 8px;
        text-decoration: none;
        transition: all 0.2s ease;
    }

    .pagination-nav-wrapper a.page-link:hover {
        color: #4f46e5;
        border-color: #4f46e5;
        background: #f5f3ff;
    }

    /* Disabled/Active States styling rules */
    .pagination-nav-wrapper .page-item.disabled span.page-link {
        color: #cbd5e1;
        background: #f8fafc;
        border-color: #e2e8f0;
        cursor: not-allowed;
    }
</style>
@endpush

@section('content')
    <div style="margin-bottom: 32px;">
        <h2 style="font-size: 24px; font-weight: 800; color: var(--text-main); letter-spacing: -0.5px;">Ecosystem Security Audit Ledger</h2>
        <p style="color: var(--text-muted); font-size: 14px; margin-top: 4px;">Comprehensive real-time tracking operations interface layer</p>
    </div>

    <!-- Live Runtime Query Filters Panel -->
    <div class="filter-panel-card">
        <form action="{{ route('superadmin.system_logs') }}" method="GET" class="filter-grid-wrapper">
            <div style="display: flex; flex-direction: column; gap: 6px;">
                <label style="font-size: 12px; font-weight: 700; color: var(--text-muted); text-transform: uppercase;">Search Infrastructure Target</label>
                <input type="text" name="search" value="{{ request('search') }}" class="form-control-input" placeholder="Search by node name or operational logs context summary...">
            </div>

            <div style="display: flex; flex-direction: column; gap: 6px;">
                <label style="font-size: 12px; font-weight: 700; color: var(--text-muted); text-transform: uppercase;">Lifecycle Action</label>
                <select name="action_filter" class="form-control-input" style="height: 46px;">
                    <option value="">All Operational States</option>
                    <option value="created" {{ request('action_filter') === 'created' ? 'selected' : '' }}>Created</option>
                    <option value="updated" {{ request('action_filter') === 'updated' ? 'selected' : '' }}>Updated</option>
                    <option value="status_toggled" {{ request('action_filter') === 'status_toggled' ? 'selected' : '' }}>Status Toggled</option>
                    <option value="deleted" {{ request('action_filter') === 'deleted' ? 'selected' : '' }}>Deleted</option>
                </select>
            </div>

            <div style="display: flex; gap: 8px;">
                <button type="submit" class="btn-filter-action">
                    <i class="fa-solid fa-filter"></i>
                    <span>Apply Filter</span>
                </button>
                @if(request()->anyFilled(['search', 'action_filter']))
                    <a href="{{ route('superadmin.system_logs') }}" class="btn-clear-action">Clear</a>
                @endif
            </div>
        </form>
    </div>

    <!-- Main Historical Audit Trail Matrix Table -->
    <div class="table-container-card">
        <div style="overflow-x: auto;">
            <table>
                <thead>
                    <tr>
                        <th style="width: 180px;">Timestamp</th>
                        <th style="width: 140px;">Action Sequence</th>
                        <th style="width: 220px;">Target Cluster Node</th>
                        <th>Architectural Description Details</th>
                        <th style="width: 140px;">Operator IP</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logs as $log)
                        <tr>
                            <td style="color: var(--text-muted); font-size: 13px; font-weight: 500;">
                                {{ $log->created_at->format('Y-m-d H:i:s') }}
                                <div style="font-size: 11px; margin-top: 2px;">{{ $log->created_at->diffForHumans() }}</div>
                            </td>
                            <td>
                                <span class="action-badge {{ $log->action }}">
                                    {{ str_replace('_', ' ', $log->action) }}
                                </span>
                            </td>
                            <td style="font-weight: 700; color: var(--text-main);">
                                {!! $log->target_node !!}
                            </td>
                            <td style="color: #475569; font-size: 13px; line-height: 1.5; max-width: 400px;">
                                {!! $log->details !!}
                                <div style="font-size: 11px; color: var(--text-muted); margin-top: 4px; font-weight: 500;">
                                    Executed by: <span style="color: #334155; font-weight:600;">{{ $log->user->name ?? 'System Automated Instance' }}</span>
                                </div>
                            </td>
                            <td style="font-family: monospace; font-size: 13px; color: var(--text-muted);">
                                {{ $log->ip_address ?? '0.0.0.0' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="text-align: center; padding: 64px; color: var(--text-muted); font-weight: 500;">
                                <i class="fa-solid fa-fingerprint" style="font-size: 32px; color: #cbd5e1; display: block; margin-bottom: 12px;"></i>
                                No structural system logs found matching criteria.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($logs->hasPages())
            <div class="pagination-nav-wrapper">
                {{ $logs->links('pagination::simple-bootstrap-5') }}
            </div>
        @endif
    </div>
@endsection