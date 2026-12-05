@extends('layouts.admin')

@section('title', 'SaaS Global Variables Configuration')

@section('content')
<div style="max-width: 1200px; margin: 0 auto;">
    
    <!-- Header Block -->
    <div style="margin-bottom: 32px;">
        <h2 style="font-size: 24px; font-weight: 800; color: var(--text-main); letter-spacing: -0.5px; margin: 0 0 4px 0;">SaaS Global Variables</h2>
        <p style="font-size: 14px; color: var(--text-muted); margin: 0;">Configure dynamic infrastructure definitions, ecosystem access variables, and system run-states.</p>
    </div>

    <!-- Alert Messaging Notifications -->
    @if(session('success'))
        <div style="background-color: #f0fdf4; border-left: 4px solid #22c55e; padding: 16px; border-radius: 8px; margin-bottom: 24px; color: #166534; font-weight: 500; font-size: 14px; display: flex; align-items: center; gap: 10px;">
            <i class="fa-solid fa-circle-check" style="color: #22c55e;"></i>
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div style="background-color: #fef2f2; border-left: 4px solid #ef4444; padding: 16px; border-radius: 8px; margin-bottom: 24px; color: #991b1b; font-size: 14px;">
            <ul style="margin: 0; padding-left: 20px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Main Settings Form Container Box -->
    <div style="background: var(--card-bg); border: 1px solid var(--border-smooth); border-radius: 20px; box-shadow: var(--shadow-sm); overflow: hidden;">
        <!-- CRITICAL FIX: Added enctype description attributes for file upload streams -->
        <form action="{{ route('superadmin.configuration.update') }}" method="POST" enctype="multipart/form-data">
            @csrf   

             <!-- Setting Row 4: Platform Title Matrix -->
            <div style="padding: 28px; border-bottom: 1px solid var(--border-smooth); display: flex; align-items: flex-start; justify-content: space-between; gap: 40px;">
                <div style="max-width: 65%;">
                    <label style="font-size: 15px; font-weight: 700; color: var(--text-main); display: block; margin-bottom: 4px;">Platform Brand Name Title</label>
                    <span style="font-size: 13px; color: var(--text-muted); line-height: 1.5;">Defines the visible workspace application title brand text string rendered at the upper-left navigation header.</span>
                </div>
                <div>
                    <input type="text" name="app_brand_name" value="{{ old('app_brand_name', $settings['app_brand_name'] ?? 'SchoolHub') }}" style="width: 200px; padding: 8px 12px; font-size: 14px; border-radius: 8px; border: 1px solid var(--border-smooth); color: var(--text-main); outline: none;">
                </div>
            </div>

         <!-- Setting Row 5: Brand Logo Graphical Upload Asset -->
            <div style="padding: 28px; display: flex; align-items: center; justify-content: space-between; gap: 40px;">
                <div style="max-width: 65%;">
                    <label style="font-size: 15px; font-weight: 700; color: var(--text-main); display: block; margin-bottom: 4px;">Platform Brand Graphical Logo</label>
                    <span style="font-size: 13px; color: var(--text-muted); line-height: 1.5;">Upload a custom image vector or bitmap asset to overwrite the default sidebar branding badge template.</span>
                </div>
                <div style="display: flex; align-items: center; gap: 16px;">
                    @php $logoPath = \App\Models\SystemSetting::where('key', 'app_brand_logo')->value('value'); @endphp
                    
                    @if($logoPath && file_exists(public_path($logoPath)))
                        <!-- FIXED: Read directly from the public asset folder layout path -->
                        <img src="{{ asset($logoPath) }}" style="height: 40px; width: 40px; object-fit: contain; border-radius: 8px; border: 1px solid var(--border-smooth); background: #f9fafb; padding: 4px;">
                    @else
                        <!-- Graceful initial placeholder indicator frame -->
                        <div style="height: 40px; width: 40px; border-radius: 8px; background: #e0e7ff; color: #4f46e5; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 16px; border: 1px dashed #c7d2fe;">
                            {{ strtoupper(substr($settings['app_brand_name'] ?? 'S', 0, 1)) }}
                        </div>
                    @endif
                    <input type="file" name="app_brand_logo" id="app_brand_logo" accept="image/*" style="font-size: 14px; color: var(--text-muted); cursor: pointer;">
                </div>
            </div>      

            <!-- Setting Row 1: Trial Length Allocation Matrix -->
            <div style="padding: 28px; border-bottom: 1px solid var(--border-smooth); display: flex; align-items: flex-start; justify-content: space-between; gap: 40px;">
                <div style="max-width: 65%;">
                    <label style="font-size: 15px; font-weight: 700; color: var(--text-main); display: block; margin-bottom: 4px;">Default Trial Window Length</label>
                    <span style="font-size: 13px; color: var(--text-muted); line-height: 1.5;">Default baseline free trial timeline allocation period length for completely fresh institutional nodes registered in database pipelines.</span>
                </div>
                <div style="display: flex; align-items: center; gap: 8px;">
                    <input type="number" name="trial_period_days" value="{{ old('trial_period_days', $settings['trial_period_days'] ?? 30) }}" min="1" max="365" style="width: 100px; padding: 8px 12px; font-size: 14px; font-weight: 600; text-align: center; border-radius: 8px; border: 1px solid var(--border-smooth); color: var(--text-main); outline: none;">
                    <span style="font-size: 14px; font-weight: 600; color: var(--text-muted);">Days</span>
                </div>
            </div>

            <!-- Setting Row 2: Registration Gate Switches -->
            <div style="padding: 28px; border-bottom: 1px solid var(--border-smooth); display: flex; align-items: flex-start; justify-content: space-between; gap: 40px;">
                <div style="max-width: 65%;">
                    <label style="font-size: 15px; font-weight: 700; color: var(--text-main); display: block; margin-bottom: 4px;">Ecosystem Registration Flag</label>
                    <span style="font-size: 13px; color: var(--text-muted); line-height: 1.5;">Global registration gate valve. Disabling this shuts off external domain mappings and public workspace registration routes instantly.</span>
                </div>
                <div>
                    <select name="registration_enabled" style="padding: 8px 16px; font-size: 14px; font-weight: 600; border-radius: 8px; border: 1px solid var(--border-smooth); color: var(--text-main); background: #ffffff; outline: none; cursor: pointer;">
                        <option value="1" {{ ($settings['registration_enabled'] ?? '1') == '1' ? 'selected' : '' }}>🟢 Open / Allowed</option>
                        <option value="0" {{ ($settings['registration_enabled'] ?? '1') == '0' ? 'selected' : '' }}>🛑 Locked / Restricted</option>
                    </select>
                </div>
            </div>

            <!-- Setting Row 3: Maintenance System Isolation States -->
            <div style="padding: 28px; border-bottom: 1px solid var(--border-smooth); display: flex; align-items: flex-start; justify-content: space-between; gap: 40px;">
                <div style="max-width: 65%;">
                    <label style="font-size: 15px; font-weight: 700; color: var(--text-main); display: block; margin-bottom: 4px;">Free Tier Maintenance Mode Isolation</label>
                    <span style="font-size: 13px; color: var(--text-muted); line-height: 1.5;">Forces system-wide maintenance mode isolation restrictions strictly across all free layer subscription domains without impacting active premium entities.</span>
                </div>
                <div>
                    <select name="maintenance_mode_free_tier" style="padding: 8px 16px; font-size: 14px; font-weight: 600; border-radius: 8px; border: 1px solid var(--border-smooth); color: var(--text-main); background: #ffffff; outline: none; cursor: pointer;">
                        <option value="0" {{ ($settings['maintenance_mode_free_tier'] ?? '0') == '0' ? 'selected' : '' }}>🛡️ Normal Operations</option>
                        <option value="1" {{ ($settings['maintenance_mode_free_tier'] ?? '0') == '1' ? 'selected' : '' }}>⚠️ Maintenance Lock Active</option>
                    </select>
                </div>
            </div>

            <!-- Bottom Action Footer Segment -->
            <div style="background: #fafafa; padding: 20px 28px; border-top: 1px solid var(--border-smooth); display: flex; justify-content: flex-end; align-items: center;">
                <button type="submit" style="background: #4f46e5; color: #ffffff; padding: 10px 24px; font-size: 14px; font-weight: 600; border-radius: 8px; border: none; cursor: pointer; box-shadow: 0 1px 2px rgba(0,0,0,0.05);">
                    <i class="fa-solid fa-floppy-disk" style="margin-right: 6px;"></i> Deploy Strategy & Sync
                </button>
            </div>

        </form>
    </div>
</div>
@endsection