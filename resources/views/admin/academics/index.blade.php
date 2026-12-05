@extends('layouts.admin')

@section('title', 'Academic Operations Workspace')

@push('styles')
<style>
    .workspace-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 24px; margin-top: 16px; }
    .portal-card { background: var(--card-bg, #ffffff); border-radius: 16px; padding: 32px; border: 1px solid var(--border-smooth, #e2e8f0); display: flex; flex-direction: column; justify-content: space-between; transition: transform 0.2s, box-shadow 0.2s; text-decoration: none; color: inherit; }
    .portal-card:hover { transform: translateY(-4px); box-shadow: 0 12px 20px -5px rgba(0, 0, 0, 0.05); border-color: #cbd5e1; }
    
    .portal-icon { width: 48px; height: 48px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 20px; margin-bottom: 20px; }
    .btn-link { display: inline-flex; align-items: center; gap: 6px; font-size: 14px; font-weight: 700; margin-top: 24px; color: #4f46e5; }
</style>
@endpush

@section('content')
    <!-- Header Block -->
    <div style="margin-bottom: 32px;">
        <h2 style="font-size: 24px; font-weight: 800; color: #1e293b; letter-spacing: -0.5px;">Academic Operations Workspace</h2>
        <p style="color: #64748b; font-size: 14px; margin-top: 4px;">Select an operations segment workspace to manage global institutional curriculum rules.</p>
    </div>

    <div class="workspace-grid">
        
        <!-- Link Card 1: Degree Programs -->
        <a href="{{ route('admin.academics.programs.index') }}" class="portal-card">
            <div>
                <div class="portal-icon" style="background: #e0e7ff; color: #4f46e5;">
                    <i class="fa-solid fa-graduation-cap"></i>
                </div>
                <h3 style="margin: 0 0 8px 0; font-size: 18px; font-weight: 800; color: #1e293b;">Programs & Tracks</h3>
                <p style="margin: 0; color: #64748b; font-size: 14px; line-height: 1.5;">Configure educational setups, allocate formal track titles, and manage total credit requirements.</p>
            </div>
            <div class="btn-link" style="color: #4f46e5;">
                Open Workspace <i class="fa-solid fa-arrow-right"></i>
            </div>
        </a>

        <!-- Link Card 2: Enrollment Terms -->
        <a href="{{ route('admin.academics.periods.index') }}" class="portal-card">
            <div>
                <div class="portal-icon" style="background: #ccfbf1; color: #0d9488;">
                    <i class="fa-solid fa-calendar-days"></i>
                </div>
                <h3 style="margin: 0 0 8px 0; font-size: 18px; font-weight: 800; color: #1e293b;">Admissions Enrollment Terms</h3>
                <p style="margin: 0; color: #64748b; font-size: 14px; line-height: 1.5;">Manage active intake loops, open new semester slots, and specify valid application timeline spans.</p>
            </div>
            <div class="btn-link" style="color: #0d9488;">
                Open Workspace <i class="fa-solid fa-arrow-right"></i>
            </div>
        </a>

    </div>
@endsection