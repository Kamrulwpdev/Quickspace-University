@extends('layouts.admin')

@section('content')
<div style="background: white; padding: 30px; border-radius: 12px; border: 1px solid #e2e8f0; max-width: 1000px; margin: 0 auto; font-family: sans-serif;">
    
    <!-- Top Header Navigation Header -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; border-bottom: 1px solid #f1f5f9; padding-bottom: 16px;">
        <div>
            <span style="font-size: 11px; font-weight: 700; color: #4f46e5; text-transform: uppercase; letter-spacing: 0.5px;">Core Applicant Dossier File</span>
            <h2 style="font-size: 26px; font-weight: 800; color: #1e293b; margin: 4px 0 0 0; letter-spacing: -0.5px;">{{ $application->full_name }}</h2>
        </div>
        <a href="{{ route('admin.admissions.index') }}" style="text-decoration: none; color: #64748b; font-weight: 600; font-size: 14px; display: inline-flex; align-items: center; gap: 4px;">
            ← Back to Queue
        </a>
    </div>

    <!-- Section 1: Target Academic Intake Plan -->
    <div style="margin-bottom: 32px;">
        <h3 style="font-size: 14px; text-transform: uppercase; color: #94a3b8; margin-bottom: 12px; letter-spacing: 0.5px; font-weight: 700;">Academic Track Target</h3>
        <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px; background: #fafafa; padding: 16px; border-radius: 8px; border: 1px solid #f1f5f9;">
            <div>
                <label style="font-size: 11px; color: #64748b; display: block; font-weight: 600;">Application Code</label>
                <span style="font-family: monospace; font-size: 14px; font-weight: 700; color: #1e293b;">{{ $application->application_number }}</span>
            </div>
            <div>
                <label style="font-size: 11px; color: #64748b; display: block; font-weight: 600;">Curriculum Program</label>
                <span style="font-size: 14px; font-weight: 700; color: #334155;">{{ $application->intended_program }}</span>
            </div>
            <div>
                <label style="font-size: 11px; color: #64748b; display: block; font-weight: 600;">Target Term / Session</label>
                <span style="font-size: 14px; font-weight: 700; color: #334155;">{{ $application->academic_semester }}</span>
            </div>
        </div>
    </div>

    <!-- Section 2: Complete Personal & Contact Information -->
    <div style="margin-bottom: 32px;">
        <h3 style="font-size: 14px; text-transform: uppercase; color: #94a3b8; margin-bottom: 12px; letter-spacing: 0.5px; font-weight: 700;">Student Personal Profiles</h3>
        <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px 32px;">
            <div>
                <label style="font-size: 12px; color: #94a3b8; font-weight: 600; display: block;">Registered Contact Phone</label>
                <p style="font-size: 15px; color: #1e293b; margin: 4px 0 0 0; font-weight: 500;">{{ $application->phone_number }}</p>
            </div>
            <div>
                <label style="font-size: 12px; color: #94a3b8; font-weight: 600; display: block;">Verification Pipeline State</label>
                <p style="margin: 4px 0 0 0;">
                    <span style="padding: 4px 10px; font-size: 11px; font-weight: 700; border-radius: 30px; text-transform: uppercase; display: inline-block;
                        @if($application->status === 'submitted') background: #eff6ff; color: #2563eb; 
                        @elseif($application->status === 'under_review') background: #fffbeb; color: #d97706;
                        @elseif($application->status === 'approved') background: #ecfdf5; color: #10b981;
                        @else background: #fef2f2; color: #dc2626; @endif">
                        {{ str_replace('_', ' ', $application->status) }}
                    </span>
                </p>
            </div>

            <!-- Dynamic Fields Additions: If you have additional database columns, display them like this -->
            @if(isset($application->email))
            <div>
                <label style="font-size: 12px; color: #94a3b8; font-weight: 600; display: block;">Email Address</label>
                <p style="font-size: 15px; color: #1e293b; margin: 4px 0 0 0;">{{ $application->email }}</p>
            </div>
            @endif

            @if(isset($application->address))
            <div>
                <label style="font-size: 12px; color: #94a3b8; font-weight: 600; display: block;">Residential Address</label>
                <p style="font-size: 15px; color: #1e293b; margin: 4px 0 0 0;">{{ $application->address }}</p>
            </div>
            @endif
        </div>
    </div>

    <!-- Section 3: Uploaded Application Documents File-Vault -->
    <div style="margin-bottom: 40px; border-top: 1px solid #f1f5f9; padding-top: 24px;">
        <h3 style="font-size: 14px; text-transform: uppercase; color: #94a3b8; margin-bottom: 12px; letter-spacing: 0.5px; font-weight: 700;">Uploaded Vault Documents</h3>
        
        <div style="display: flex; flex-direction: column; gap: 12px;">
            @if($application->academic_transcript_path)
                <div style="display: flex; align-items: center; justify-content: space-between; padding: 14px 20px; border: 1px solid #e2e8f0; border-radius: 8px; background: #fff;">
                    <div style="display: flex; align-items: center; gap: 12px;">
                        <span style="font-size: 24px; color: #ef4444;"><i class="fa-solid fa-file-pdf"></i></span>
                        <div>
                            <strong style="font-size: 14px; color: #334155; display: block;">Official Academic Transcript</strong>
                            <span style="font-size: 11px; color: #94a3b8;">Stored secure verification file asset</span>
                        </div>
                    </div>
                    <a href="{{ asset($application->academic_transcript_path) }}" target="_blank" style="text-decoration: none; background: #475569; color: white; padding: 6px 14px; font-size: 12px; border-radius: 6px; font-weight: 600;">
                        Open Document File
                    </a>
                </div>
            @else
                <div style="padding: 16px; border: 1px dashed #cbd5e1; border-radius: 8px; text-align: center; color: #94a3b8; font-size: 13px;">
                    No uploaded academic transcripts found attached onto this record file.
                </div>
            @endif
            
            <!-- Optional field space for other structural uploads like Passport/NID pictures if needed later -->
        </div>
    </div>

    <!-- Section 4: Administrative Decision Actions & Verdict Logs -->
    <div style="background: #f8fafc; padding: 24px; border-radius: 12px; border: 1px solid #e2e8f0;">
        <h4 style="margin: 0 0 6px 0; color: #334155; font-size: 16px; font-weight: 700;">Administrative Verdict Controls</h4>
        <p style="margin: 0 0 16px 0; color: #64748b; font-size: 13px;">Update applicant qualification flags and update processing pipeline tags instantly.</p>
        
        <form action="{{ route('admin.admissions.evaluate', $application->id) }}" method="POST">
            @csrf
            <div style="margin-bottom: 20px;">
                <label style="display: block; font-size: 12px; color: #475569; margin-bottom: 6px; font-weight: 700; text-transform: uppercase;">Reviewer Evaluation Remarks</label>
                <textarea name="reviewer_remarks" rows="3" style="width: 100%; border: 1px solid #cbd5e1; border-radius: 8px; padding: 12px; box-sizing: border-box; font-size: 14px; outline: none;" placeholder="Provide explicit reason strings regarding background validation, records confirmation..."></textarea>
            </div>
            
            <div style="display: flex; gap: 10px;">
                <button type="submit" name="status" value="approved" style="background: #10b981; color: white; padding: 10px 20px; border: none; border-radius: 8px; cursor: pointer; font-weight: 700; font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px;">✓ Approve & Admit</button>
                <button type="submit" name="status" value="under_review" style="background: #d97706; color: white; padding: 10px 20px; border: none; border-radius: 8px; cursor: pointer; font-weight: 700; font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px;">🔍 Mark Under Review</button>
                <button type="submit" name="status" value="rejected" style="background: #dc2626; color: white; padding: 10px 20px; border: none; border-radius: 8px; cursor: pointer; font-weight: 700; font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px;">✖ Reject File</button>
            </div>
        </form>
    </div>

</div>
@endsection