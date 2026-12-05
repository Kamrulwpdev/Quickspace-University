@extends('layouts.admin')

@section('title', 'Application Pipeline Audit Status')

@push('styles')
<style>
    .status-panel-card { background: var(--card-bg); border-radius: 20px; padding: 32px; border: 1px solid var(--border-smooth); box-shadow: var(--shadow-sm); max-width: 750px; margin: 0 auto; text-align: center; }
    .status-badge-indicator { display: inline-flex; align-items: center; gap: 8px; font-size: 14px; font-weight: 800; padding: 8px 20px; border-radius: 50px; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 24px; }
    
    /* Dynamic Pipeline State Badges */
    .status-badge-indicator.draft { background: #f1f5f9; color: #475569; }
    .status-badge-indicator.submitted { background: #eff6ff; color: #2563eb; }
    .status-badge-indicator.under_review { background: #fffbeb; color: #d97706; }
    .status-badge-indicator.approved { background: #ecfdf5; color: #10b981; }
    .status-badge-indicator.rejected { background: #fef2f2; color: #dc2626; }

    .matrix-info-row { display: flex; justify-content: space-between; padding: 14px 0; border-bottom: 1px solid var(--border-smooth); font-size: 14px; text-align: left; }
    .matrix-label { color: var(--text-muted); font-weight: 600; }
    .matrix-value { color: var(--text-main); font-weight: 700; }
    
    .remarks-box { background: #fffbeb; border: 1px dashed #f59e0b; border-radius: 12px; padding: 18px; margin-top: 24px; text-align: left; }
</style>
@endpush

@section('content')
    <div class="status-panel-card">
        <!-- Render Current Processing State -->
        <div class="status-badge-indicator {{ $application->status }}">
            <i class="fa-solid fa-circle-dot"></i>
            <span>{{ str_replace('_', ' ', $application->status) }}</span>
        </div>

        <h2 style="font-size: 22px; font-weight: 800; color: var(--text-main); margin-bottom: 6px;">
            Application Record: {{ $application->application_number }}
        </h2>
        <p style="color: var(--text-muted); font-size: 14px; margin-bottom: 32px;">
            Your file lifecycle profile is registered and securely tracked in the screening channel grid.
        </p>

        <!-- Parameter Metrics Details Table Wrapper -->
        <div style="margin-bottom: 24px;">
            <div class="matrix-info-row">
                <span class="matrix-label">Applicant Legal Name</span>
                <span class="matrix-value">{{ $application->full_name }}</span>
            </div>
            <div class="matrix-info-row">
                <span class="matrix-label">Intended Major/Program</span>
                <span class="matrix-value">{{ $application->intended_program }}</span>
            </div>
            <div class="matrix-info-row">
                <span class="matrix-label">Target Term Intake</span>
                <span class="matrix-value">{{ $application->academic_semester }}</span>
            </div>
            <div class="matrix-info-row">
                <span class="matrix-label">File Submitted Timestamp</span>
                <span class="matrix-value">{{ $application->updated_at->format('Y-m-d H:i') }}</span>
            </div>
        </div>

        <!-- Evaluation Officer Feedback Branch -->
        @if($application->reviewer_remarks)
            <div class="remarks-box">
                <h4 style="margin: 0 0 6px 0; font-size: 13px; font-weight: 700; color: #b45309; text-transform: uppercase;">
                    Academic Board Evaluation Remarks:
                </h4>
                <p style="margin: 0; font-size: 13px; color: #78350f; line-height: 1.5;">
                    {{ $application->reviewer_remarks }}
                </p>
            </div>
        @endif

        @if($application->status === 'draft')
            <div style="margin-top: 32px;">
                <a href="{{ route('admissions.portal.apply') }}" style="background: #4f46e5; color: white; padding: 12px 24px; border-radius: 10px; text-decoration: none; font-weight: 700; font-size: 14px; display: inline-block;">
                    Complete Intake Matrix Form
                </a>
            </div>
        @endif
    </div>
@endsection