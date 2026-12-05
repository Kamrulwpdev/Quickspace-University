@extends('layouts.admin')

@section('title', 'Admissions Intake Screening Grid')

@push('styles')
<style>
    .screening-panel-card { background: var(--card-bg); border-radius: 16px; padding: 24px; border: 1px solid var(--border-smooth); box-shadow: var(--shadow-sm); margin-bottom: 24px; }
    .screening-grid-wrapper { display: flex; gap: 16px; align-items: end; }
    
    .table-container-card { padding: 0; overflow: hidden; border: 1px solid var(--border-smooth); box-shadow: var(--shadow-sm); width: 100%; background: var(--card-bg); border-radius: 20px; }
    table { width: 100%; border-collapse: collapse; text-align: left; }
    th { padding: 18px 24px; font-size: 12px; color: var(--text-muted); font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; background: #fafafa; border-bottom: 1px solid var(--border-smooth); }
    td { padding: 18px 24px; font-size: 14px; border-bottom: 1px solid var(--border-smooth); color: #334155; vertical-align: middle; }
    
    .status-badge { display: inline-flex; align-items: center; gap: 6px; font-size: 11px; font-weight: 700; padding: 4px 10px; border-radius: 30px; text-transform: uppercase; }
    .status-badge.draft { background: #f1f5f9; color: #475569; }
    .status-badge.submitted { background: #eff6ff; color: #2563eb; }
    .status-badge.under_review { background: #fffbeb; color: #d97706; }
    .status-badge.approved { background: #ecfdf5; color: #10b981; }
    .status-badge.rejected { background: #fef2f2; color: #dc2626; }

    .action-btn-trigger { border: 1px solid var(--border-smooth); padding: 6px 12px; border-radius: 6px; background: white; font-size: 12px; font-weight:600; cursor: pointer; text-decoration: none; color: #475569; display: inline-flex; align-items: center; gap: 4px; }
    .action-btn-trigger:hover { border-color: #4f46e5; color: #4f46e5; }
</style>
@endpush

@section('content')
    <div style="margin-bottom: 32px;">
        <h2 style="font-size: 24px; font-weight: 800; color: var(--text-main); letter-spacing: -0.5px;">Admissions Evaluation Command Space</h2>
        <p style="color: var(--text-muted); font-size: 14px; margin-top: 4px;">Review applicant parameter data matrices and process qualification state pipelines</p>
    </div>

    <!-- Active Screening Query Filters Box -->
    <div class="screening-panel-card">
        <form action="{{ route('admin.admissions.index') }}" method="GET" class="screening-grid-wrapper">
            <div style="display: flex; flex-direction: column; gap: 6px; width: 250px;">
                <label style="font-size: 12px; font-weight: 700; color: var(--text-muted); text-transform: uppercase;">Lifecycle Status Filter</label>
                <select name="status_filter" class="form-control-input" style="padding: 12px; border-radius:10px; border:1px solid var(--border-smooth); outline:none;" onchange="this.form.submit()">
                    <option value="">All Verification States</option>
                    <option value="submitted" {{ request('status_filter') === 'submitted' ? 'selected' : '' }}>Submitted (Pending)</option>
                    <option value="under_review" {{ request('status_filter') === 'under_review' ? 'selected' : '' }}>Under Review</option>
                    <option value="approved" {{ request('status_filter') === 'approved' ? 'selected' : '' }}>Approved / Admitted</option>
                    <option value="rejected" {{ request('status_filter') === 'rejected' ? 'selected' : '' }}>Rejected / Denied</option>
                </select>
            </div>
        </form>
    </div>

    <!-- Core Interactive Data Matrix Grid -->
    <div class="table-container-card">
        <div style="overflow-x: auto;">
            <table>
                <thead>
                    <tr>
                        <th style="width: 140px;">App Number</th>
                        <th>Applicant Particulars</th>
                        <th>Target Curriculum Program</th>
                        <th style="width: 130px;">Verification State</th>
                        <th style="width: 280px; text-align: right;">Screening Controls</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($applications as $app)
                        <tr>
                            <td style="font-family: monospace; font-weight:700; color: var(--text-main);">{{ $app->application_number }}</td>
                            <td>
                                <div style="font-weight: 700; color: #1e293b;">{{ $app->full_name }}</div>
                                <div style="font-size: 12px; color: var(--text-muted);">{{ $app->phone_number }}</div>
                            </td>
                            <td>
                                <div style="font-weight: 600; color: #334155;">{{ $app->intended_program }}</div>
                                <div style="font-size: 11px; color: var(--text-muted);">Term: {{ $app->academic_semester }}</div>
                            </td>
                            <td>
                                <span class="status-badge {{ $app->status }}">
                                    {{ str_replace('_', ' ', $app->status) }}
                                </span>
                            </td>
                            <td style="text-align: right;">
                                <div style="display: flex; gap: 6px; justify-content: flex-end; align-items: center;">
                                    
                                    <!-- Primary Eye Detail Viewer Trigger -->
                                    <a href="{{ route('admin.admissions.show', $app->id) }}" class="action-btn-trigger" style="border-color: rgba(79,70,229,0.2); background: #fdfdfd;" title="Open Core Application Dossier">
                                        <i class="fa-solid fa-eye" style="color: #4f46e5;"></i> View Details
                                    </a>

                                    @if($app->academic_transcript_path)
                                        <a href="{{ asset($app->academic_transcript_path) }}" target="_blank" class="action-btn-trigger" title="Open File Vault Transcript">
                                            <i class="fa-solid fa-file-invoice"></i> Docs
                                        </a>
                                    @endif
                                    
                                    <!-- Inline Quick Action Execution Forms -->
                                    <form action="{{ route('admin.admissions.evaluate', $app->id) }}" method="POST" style="display: inline-flex; gap: 4px; margin: 0;">
                                        @csrf
                                        <input type="hidden" name="reviewer_remarks" value="Verified and approved via academic desk operations review registry metrics loop.">
                                        
                                        @if($app->status === 'submitted')
                                            <button type="submit" name="status" value="under_review" class="action-btn-trigger" style="color: #d97706;">
                                                <i class="fa-solid fa-magnifying-glass"></i> Review
                                            </button>
                                        @endif
                                        @if($app->status === 'submitted' || $app->status === 'under_review')
                                            <button type="submit" name="status" value="approved" class="action-btn-trigger" style="color: #10b981; border-color: rgba(16,185,129,0.3);">
                                                <i class="fa-solid fa-check"></i> Admit
                                            </button>
                                        @endif
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="text-align: center; padding: 64px; color: var(--text-muted);">
                                <i class="fa-solid fa-folder-open" style="font-size: 32px; color: #cbd5e1; display: block; margin-bottom: 12px;"></i>
                                No active admission entry profiles found in this selection tracking filter.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($applications->hasPages())
            <div class="pagination-nav-wrapper" style="padding: 24px; border-top: 1px solid var(--border-smooth); background: #fafafa;">
                {{ $applications->links('pagination::simple-bootstrap-5') }}
            </div>
        @endif
    </div>
@endsection