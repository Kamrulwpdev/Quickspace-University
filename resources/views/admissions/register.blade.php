@extends('layouts.guest')

@section('title', 'Create Applicant Portal Credentials Account')

@section('content')
<div style="background: #ffffff; border-radius: 20px; padding: 40px; box-shadow: 0 4px 20px rgba(0,0,0,0.05); width: 100%; max-width: 440px; border: 1px solid #e2e8f0;">
    <div style="text-align: center; margin-bottom: 28px;">
        <h2 style="font-size: 24px; font-weight: 800; color: #1e293b; letter-spacing: -0.5px;">Applicant Workspace</h2>
        <p style="color: #64748b; font-size: 14px; margin-top: 4px;">Initialize account to register admissions entries profile</p>
    </div>

    <!-- Processing Submissions Handler -->
    <form action="{{ route('admissions.register.submit') }}" method="POST" style="display: flex; flex-direction: column; gap: 16px;">
        @csrf
        
        <div style="display: flex; flex-direction: column; gap: 6px;">
            <label style="font-size: 11px; font-weight: 700; color: #64748b; text-transform: uppercase;">Full Legal Name</label>
            <input type="text" name="name" style="padding: 12px 16px; border: 1px solid #cbd5e1; border-radius: 10px; font-size: 14px;" required placeholder="John Doe">
        </div>

        <div style="display: flex; flex-direction: column; gap: 6px;">
            <label style="font-size: 11px; font-weight: 700; color: #64748b; text-transform: uppercase;">Secure Email Node</label>
            <input type="email" name="email" style="padding: 12px 16px; border: 1px solid #cbd5e1; border-radius: 10px; font-size: 14px;" required placeholder="name@domain.com">
        </div>

        <div style="display: flex; flex-direction: column; gap: 6px;">
            <label style="font-size: 11px; font-weight: 700; color: #64748b; text-transform: uppercase;">Password Verification</label>
            <input type="password" name="password" style="padding: 12px 16px; border: 1px solid #cbd5e1; border-radius: 10px; font-size: 14px;" required placeholder="••••••••">
        </div>

        <div style="display: flex; flex-direction: column; gap: 6px;">
            <label style="font-size: 11px; font-weight: 700; color: #64748b; text-transform: uppercase;">Confirm Security Phrase</label>
            <input type="password" name="password_confirmation" style="padding: 12px 16px; border: 1px solid #cbd5e1; border-radius: 10px; font-size: 14px;" required placeholder="••••••••">
        </div>

        <button type="submit" style="background: #4f46e5; color: white; border: none; padding: 14px; border-radius: 10px; font-size: 14px; font-weight: 700; cursor: pointer; margin-top: 8px;">
            Register Account Workspace
        </button>
    </form>

    <div style="text-align: center; margin-top: 24px; font-size: 13px; color: #64748b;">
        Existing prospective candidate file? <a href="{{ route('admissions.login') }}" style="color: #4f46e5; text-decoration: none; font-weight: 600;">Sign In Instead</a>
    </div>
</div>
@endsection