@extends('layouts.guest')

@section('title', 'Sign In Prospective Candidate Portal Hub')

@section('content')
<div style="background: #ffffff; border-radius: 20px; padding: 40px; box-shadow: 0 4px 20px rgba(0,0,0,0.05); width: 100%; max-width: 440px; border: 1px solid #e2e8f0;">
    <div style="text-align: center; margin-bottom: 28px;">
        <h2 style="font-size: 24px; font-weight: 800; color: #1e293b; letter-spacing: -0.5px;">Applicant Portal Access</h2>
        <p style="color: #64748b; font-size: 14px; margin-top: 4px;">Sign in to track credentials screening evaluation statuses</p>
    </div>

    <!-- Error Alerts Output Stack block wrapper -->
    @if ($errors->any())
        <div style="background: #fef2f2; border: 1px solid #fca5a5; padding: 12px; border-radius: 8px; margin-bottom: 16px; font-size: 13px; color: #991b1b;">
            {{ $errors->first() }}
        </div>
    @endif

    <form action="{{ route('admissions.login.submit') }}" method="POST" style="display: flex; flex-direction: column; gap: 16px;">
        @csrf
        
        <div style="display: flex; flex-direction: column; gap: 6px;">
            <label style="font-size: 11px; font-weight: 700; color: #64748b; text-transform: uppercase;">Registered Email</label>
            <input type="email" name="email" value="{{ old('email') }}" style="padding: 12px 16px; border: 1px solid #cbd5e1; border-radius: 10px; font-size: 14px;" required placeholder="name@domain.com">
        </div>

        <div style="display: flex; flex-direction: column; gap: 6px;">
            <label style="font-size: 11px; font-weight: 700; color: #64748b; text-transform: uppercase;">Security Account Password</label>
            <input type="password" name="password" style="padding: 12px 16px; border: 1px solid #cbd5e1; border-radius: 10px; font-size: 14px;" required placeholder="••••••••">
        </div>

        <button type="submit" style="background: #4f46e5; color: white; border: none; padding: 14px; border-radius: 10px; font-size: 14px; font-weight: 700; cursor: pointer; margin-top: 8px;">
            Access Candidate Portal Node
        </button>
    </form>

    <div style="text-align: center; margin-top: 24px; font-size: 13px; color: #64748b;">
        New candidate profile entry? <a href="{{ route('admissions.register') }}" style="color: #4f46e5; text-decoration: none; font-weight: 600;">Open Workspace Account</a>
    </div>
</div>
@endsection