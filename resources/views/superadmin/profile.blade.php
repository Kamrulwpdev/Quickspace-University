@extends('layouts.admin')

@section('title', 'Admin Profile Settings')

@section('content')
<div style="max-width: 800px; margin: 0 auto;">
    
    <!-- Header Block -->
    <div style="margin-bottom: 32px;">
        <h2 style="font-size: 24px; font-weight: 800; color: var(--text-main); letter-spacing: -0.5px; margin: 0 0 4px 0;">Admin Profile</h2>
        <p style="font-size: 14px; color: var(--text-muted); margin: 0;">Manage your master operational identity credentials and secure administrative keys.</p>
    </div>

    <!-- Feedback Banner Messages -->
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

    <!-- Profile Management Card Wrapper -->
    <div style="background: var(--card-bg); border: 1px solid var(--border-smooth); border-radius: 20px; box-shadow: var(--shadow-sm); overflow: hidden;">
          <!-- Add enctype attribute here so files can transfer -->
<form action="{{ route('superadmin.profile.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <!-- Identity Core Section -->
            <div style="padding: 28px; border-bottom: 1px solid var(--border-smooth);">
                <h3 style="font-size: 16px; font-weight: 700; color: var(--text-main); margin: 0 0 20px 0;">Account Coordinates</h3>
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                    <div>
                        <label style="font-size: 13px; font-weight: 600; color: var(--text-muted); display: block; margin-bottom: 6px;">Master System Identity Name</label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}" style="width: 100%; padding: 10px 14px; font-size: 14px; border-radius: 8px; border: 1px solid var(--border-smooth); color: var(--text-main); background: transparent; outline: none; box-sizing: border-box;">
                    </div>
                     <div style="grid-column: span 2; margin-top: 12px;">
                        <label style="font-size: 13px; font-weight: 600; color: var(--text-muted); display: block; margin-bottom: 6px;">Profile Avatar Asset</label>
                        @if(auth()->user()->avatar)
                        <!-- avatar stores path like "avatars/filename.png" -->
                        <img src="{{ route('superadmin.file.stream', ['path' => auth()->user()->avatar]) }}" style="height: 40px; width: 40px; border-radius: 50%;">
                    @else
                        <img src="{{ asset('default-avatar.png') }}" style="height: 40px; width: 40px; border-radius: 50%;">

                                <div style="width: 48px; height: 48px; border-radius: 50%; background: #eef2ff; color: #4f46e5; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 14px; text-transform: uppercase;">
                                    {{ Str::limit($user->name, 2, '') }}
                                </div>
                            @endif
                            <input type="file" name="avatar" style="font-size: 14px; color: var(--text-muted);">
                        </div>
                    </div>
                    <div>
                        <label style="font-size: 13px; font-weight: 600; color: var(--text-muted); display: block; margin-bottom: 6px;">Root Authority Email Endpoint</label>
                        <input type="email" name="email" value="{{ old('email', $user->email) }}" style="width: 100%; padding: 10px 14px; font-size: 14px; border-radius: 8px; border: 1px solid var(--border-smooth); color: var(--text-main); background: transparent; outline: none; box-sizing: border-box;">
                    </div>
                </div>
            </div>

            <!-- Cryptographic Access Pipeline Modification Group -->
            <div style="padding: 28px;">
                <h3 style="font-size: 16px; font-weight: 700; color: var(--text-main); margin: 0 0 4px 0;">Security Keys Synchronization</h3>
                <p style="font-size: 13px; color: var(--text-muted); margin: 0 20px 20px 0;">Leave these parameter contexts blank if you do not desire an architecture password lifecycle sequence change.</p>

                <div style="display: flex; flex-direction: column; gap: 16px;">
                    <div>
                        <label style="font-size: 13px; font-weight: 600; color: var(--text-muted); display: block; margin-bottom: 6px;">Verify Current Password Target</label>
                        <input type="password" name="current_password" style="width: 100%; padding: 10px 14px; font-size: 14px; border-radius: 8px; border: 1px solid var(--border-smooth); color: var(--text-main); background: transparent; outline: none; box-sizing: border-box;">
                    </div>
                    
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                        <div>
                            <label style="font-size: 13px; font-weight: 600; color: var(--text-muted); display: block; margin-bottom: 6px;">New Allocation Cipher Password</label>
                            <input type="password" name="new_password" style="width: 100%; padding: 10px 14px; font-size: 14px; border-radius: 8px; border: 1px solid var(--border-smooth); color: var(--text-main); background: transparent; outline: none; box-sizing: border-box;">
                        </div>
                        <div>
                            <label style="font-size: 13px; font-weight: 600; color: var(--text-muted); display: block; margin-bottom: 6px;">Re-Type Pass Confirmation Verification</label>
                            <input type="password" name="new_password_confirmation" style="width: 100%; padding: 10px 14px; font-size: 14px; border-radius: 8px; border: 1px solid var(--border-smooth); color: var(--text-main); background: transparent; outline: none; box-sizing: border-box;">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bottom Action Footer Segment -->
            <div style="background: #fafafa; padding: 20px 28px; border-top: 1px solid var(--border-smooth); display: flex; justify-content: flex-end; align-items: center;">
                <button type="submit" style="background: #4f46e5; color: #ffffff; padding: 10px 24px; font-size: 14px; font-weight: 600; border-radius: 8px; border: none; cursor: pointer; box-shadow: 0 1px 2px rgba(0,0,0,0.05);">
                    <i class="fa-solid fa-user-shield" style="margin-right: 6px;"></i> Update Master Profile
                </button>
            </div>

        </form>
    </div>
</div>
@endsection