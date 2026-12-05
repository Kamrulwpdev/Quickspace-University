@extends('layouts.admin')

@section('title', 'Manage Account Settings')

@section('content')
<div class="form-container-card" style="background: white; padding: 32px; border-radius: 20px; border: 1px solid #e2e8f0; max-width: 650px; margin: 0 auto;">
    <div style="margin-bottom: 24px; border-bottom: 1px solid #e2e8f0; padding-bottom: 12px;">
        <h3 style="font-size: 18px; font-weight: 700; color: #1e293b;">Account Parameters & Security</h3>
        <p style="color: #64748b; font-size: 13px;">Update your core student profile account access nodes</p>
    </div>

    @if(session('success'))
        <div style="background: #f0fdf4; color: #15803d; padding: 12px; border-radius: 8px; margin-bottom: 16px; font-size: 14px; font-weight: 600;">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('admissions.portal.profile.update') }}" method="POST">
        @csrf
        <div style="display: flex; flex-direction: column; gap: 16px;">
            <div style="display: flex; flex-direction: column; gap: 6px;">
                <label style="font-size: 12px; font-weight: 700; color: #64748b; text-transform: uppercase;">System Email (Read-Only)</label>
                <input type="email" value="{{ $user->email }}" class="input-element" style="background: #f8fafc; color: #94a3b8; cursor: not-allowed;" disabled>
            </div>

            <div style="display: flex; flex-direction: column; gap: 6px;">
                <label style="font-size: 12px; font-weight: 700; color: #64748b; text-transform: uppercase;">Full Registration Name</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" class="input-element" required>
            </div>

            <div style="display: flex; flex-direction: column; gap: 6px;">
                <label style="font-size: 12px; font-weight: 700; color: #64748b; text-transform: uppercase;">New Password (Leave blank to keep current)</label>
                <input type="password" name="password" class="input-element" placeholder="••••••••">
            </div>

            <div style="display: flex; flex-direction: column; gap: 6px;">
                <label style="font-size: 12px; font-weight: 700; color: #64748b; text-transform: uppercase;">Confirm New Password</label>
                <input type="password" name="password_confirmation" class="input-element" placeholder="••••••••">
            </div>

            <div style="margin-top: 12px; text-align: right;">
                <button type="submit" class="btn-action-submit" style="background: #4f46e5; color: white; padding: 10px 24px; border: none; border-radius: 8px; font-weight: 600; cursor: pointer;">Save Profile Metrics</button>
            </div>
        </div>
    </form>
</div>
@endsection