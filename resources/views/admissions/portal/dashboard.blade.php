@extends('layouts.admin')

@section('content')
<div style="padding: 20px; background: #ffffff; border-radius: 16px;">
    <div style="margin-bottom: 24px; text-align: center;">
        <h2 style="font-size: 24px; font-weight: 800; color: #1e293b;">Applicant Workspace</h2>
        <p style="color: #64748b; font-size: 14px;">Manage your university admission portfolio pipelines</p>
    </div>

    @if(!$application)
        <!-- Empty State: Hasn't started application yet -->
        <div style="text-align: center; padding: 32px; border: 2px dashed #e2e8f0; border-radius: 12px; background: #f8fafc;">
            <p style="color: #475569; font-size: 15px; margin-bottom: 20px; font-weight: 500;">
                You haven't initiated an intake profile record yet.
            </p>
            <a href="{{ route('admissions.portal.apply') }}" 
               style="display: inline-block; background: #4f46e5; color: white; padding: 12px 24px; border-radius: 8px; text-decoration: none; font-weight: 700; box-shadow: 0 4px 6px -1px rgba(79, 70, 229, 0.2);">
               Start Application Process
            </a>
        </div>
    @else
        <!-- Active State: Application exists -->
        <div style="border: 1px solid #e2e8f0; padding: 20px; border-radius: 12px; background: #f8fafc;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
                <span style="font-size: 13px; font-weight: 700; color: #64748b; text-transform: uppercase;">File Registry Code</span>
                <span style="font-family: monospace; font-weight: 800; color: #1e293b;">{{ $application->application_number }}</span>
            </div>
            
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
                <span style="font-size: 13px; font-weight: 700; color: #64748b; text-transform: uppercase;">Program Tracking</span>
                <span style="font-weight: 600; color: #334155;">{{ $application->intended_program }}</span>
            </div>

            <div style="display: flex; justify-content: space-between; align-items: center; padding-top: 12px; border-top: 1px solid #e2e8f0;">
                <span style="font-size: 13px; font-weight: 700; color: #64748b; text-transform: uppercase;">Lifecycle Status</span>
                <span style="font-weight: 700; text-transform: uppercase; font-size: 12px; padding: 4px 10px; border-radius: 20px; 
                    @if($application->status === 'draft') background: #e2e8f0; color: #475569;
                    @elseif($application->status === 'submitted') background: #dbeafe; color: #1e40af;
                    @else background: #d1fae5; color: #065f46; @endif">
                    {{ $application->status }}
                </span>
            </div>

            @if($application->status === 'draft')
                <div style="margin-top: 20px; text-align: center;">
                    <a href="{{ route('admissions.portal.apply') }}" style="color: #4f46e5; font-size: 14px; font-weight: 700; text-decoration: underline;">
                        Resume editing saved draft file →
                    </a>
                </div>
            @endif
        </div>
    @endif
</div>
@endsection