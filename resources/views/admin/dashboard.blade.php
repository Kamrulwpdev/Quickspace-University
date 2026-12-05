@extends('layouts.admin')

@section('content')
<div style="padding: 24px;">
    <h2 style="font-size: 22px; font-weight: 700; color: #1e293b; margin-bottom: 24px;">Institution Desk Command Hub</h2>
    
    <!-- Analytics Counter Blocks Grid -->
    <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-bottom: 32px;">
        <div style="background: white; padding: 24px; border-radius: 12px; border: 1px solid #e2e8f0;">
            <p style="font-size: 12px; font-weight: 700; color: #64748b; text-transform: uppercase;">Total Intake Profiles</p>
            <h3 style="font-size: 28px; font-weight: 800; color: #1e293b; margin-top: 8px;">{{ $metrics['total_apps'] }}</h3>
        </div>
        
        <div style="background: white; padding: 24px; border-radius: 12px; border: 1px solid #e2e8f0;">
            <p style="font-size: 12px; font-weight: 700; color: #64748b; text-transform: uppercase;">Pending Screening Review</p>
            <h3 style="font-size: 28px; font-weight: 800; color: #4f46e5; margin-top: 8px;">{{ $metrics['pending_review'] }}</h3>
        </div>

        <div style="background: white; padding: 24px; border-radius: 12px; border: 1px solid #e2e8f0;">
            <p style="font-size: 12px; font-weight: 700; color: #64748b; text-transform: uppercase;">Approved Registries</p>
            <h3 style="font-size: 28px; font-weight: 800; color: #16a34a; margin-top: 8px;">{{ $metrics['approved'] }}</h3>
        </div>
    </div>

    <div style="text-align: left;">
        <a href="{{ route('admin.admissions.index') }}" style="background: #4f46e5; color: white; padding: 12px 24px; border-radius: 8px; text-decoration: none; font-weight: 600; display: inline-block;">
            <i class="fa-solid fa-folder-open" style="margin-right: 8px;"></i> Open Admission Processing Queue
        </a>
    </div>
</div>
@endsection