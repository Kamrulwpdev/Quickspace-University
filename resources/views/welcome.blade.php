<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>University Academic Ecosystem & Central CMS Matrix</title>
    
    <!-- Fonts & Icons Structure Hooks -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root { --brand-primary: #4f46e5; --text-main: #0f172a; --text-muted: #64748b; --surface-bg: #f8fafc; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; margin: 0; background: var(--surface-bg); color: var(--text-main); }
        
        /* Premium Public Navigation Ribbon matrix layout */
        .public-navbar-ribbon { display: flex; align-items: center; justify-content: space-between; padding: 20px 40px; background: #ffffff; border-bottom: 1px solid #e2e8f0; }
        .nav-brand-logo { font-size: 20px; font-weight: 800; color: var(--brand-primary); text-decoration: none; display: flex; align-items: center; gap: 8px; }
        .nav-links-cluster { display: flex; gap: 32px; list-style: none; margin: 0; padding: 0; }
        .nav-link-anchor { text-decoration: none; color: #475569; font-size: 14px; font-weight: 600; transition: color 0.2s; }
        .nav-link-anchor:hover { color: var(--brand-primary); }

        .btn-portal-entry { background: var(--brand-primary); color: #ffffff; padding: 10px 20px; border-radius: 8px; text-decoration: none; font-size: 14px; font-weight: 700; transition: background 0.2s; }
        .btn-portal-entry:hover { background: #4338ca; }

        /* Public Display Spaces */
        .hero-banner-showcase { text-align: center; padding: 120px 24px; background: radial-gradient(circle at top right, #f5f3ff, #ffffff); }
        .hero-title { font-size: 48px; font-weight: 800; color: #1e293b; letter-spacing: -1px; margin: 0 0 16px 0; }
        .hero-subtitle { font-size: 18px; color: var(--text-muted); max-width: 600px; margin: 0 auto 32px auto; line-height: 1.6; }

        .matrix-cards-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 24px; max-width: 1100px; margin: -40px auto 80px auto; padding: 0 24px; }
        .feature-card-node { background: #ffffff; border: 1px solid #e2e8f0; border-radius: 16px; padding: 32px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); text-align: center; }
        .feature-icon-wrapper { width: 48px; height: 48px; background: #eeebff; color: var(--brand-primary); border-radius: 12px; display: inline-flex; align-items: center; justify-content: center; font-size: 20px; margin-bottom: 20px; }
    </style>
</head>
<body>

    <!-- Public Facing Top-Bar Core Header Navigation Frame Layout -->
    <nav class="public-navbar-ribbon">
        <a href="/" class="nav-brand-logo">
            <i class="fa-solid fa-graduation-cap"></i>
            <span>University CMS</span>
        </a>
        
        <ul class="nav-links-cluster">
            <li><a href="{{ route('public.about') }}" class="nav-link-anchor">About University</a></li>
            <li><a href="{{ route('public.programs') }}" class="nav-link-anchor">Academic Curriculums</a></li>
            <li><a href="{{ route('public.contact') }}" class="nav-link-anchor">Contact Desks</a></li>
        </ul>

        <div style="display: flex; align-items: center; gap: 16px;">
            @auth
             {{--    <a href="{{ Auth::user()->user_type === 'super_admin' ? route('superadmin.dashboard') : route('tenant.dashboard') }}" class="btn-portal-entry">
                    Go to Portal Dashboard
                </a> --}}
                <a href="{{ Auth::user()->user_type === 'super_admin' ? route('superadmin.dashboard') : route('admin.dashboard') }}" class="btn-portal-entry">
    Go to Portal Dashboard
</a>
            @else
                <a href="{{ route('login') }}" style="text-decoration: none; color: #475569; font-size: 14px; font-weight: 700;">Sign In</a>
                <a href="{{ route('admissions.index') }}" class="btn-portal-entry">Apply Now</a>
            @endauth
        </div>
    </nav>

    <!-- Main Dynamic Hero Section -->
    <header class="hero-banner-showcase">
        <h1 class="hero-title">Shaping Future Academic Frontiers</h1>
        <p class="hero-subtitle">Access world-class institutional management spaces, multi-role communication channels, and secure student-faculty information tracking modules.</p>
        <div style="display: flex; gap: 16px; justify-content: center;">
            <a href="{{ route('admissions.index') }}" class="btn-portal-entry" style="padding: 14px 28px; font-size: 15px;">
                <i class="fa-solid fa-paper-plane" style="margin-right: 6px;"></i> Initiate Admission Application
            </a>
            <a href="{{ route('public.programs') }}" class="btn-portal-entry" style="background: #ffffff; color: #475569; border: 1px solid #cbd5e1; padding: 14px 28px; font-size: 15px;">
                Explore Academic Programs
            </a>
        </div>
    </header>

    <!-- Core Portal Gateways Informational Node Block Layout Matrix -->
    <section class="matrix-cards-grid">
        <div class="feature-card-node">
            <div class="feature-icon-wrapper"><i class="fa-solid fa-user-shield"></i></div>
            <h3 style="font-size: 18px; margin: 0 0 10px 0;">Central Admin Hub</h3>
            <p style="color: var(--text-muted); font-size: 13px; line-height: 1.5; margin: 0;">Comprehensive campus logistics management, enrollment pipeline screening control, and dynamic systems configurations.</p>
        </div>
        
        <div class="feature-card-node">
            <div class="feature-icon-wrapper"><i class="fa-solid fa-id-badge"></i></div>
            <h3 style="font-size: 18px; margin: 0 0 10px 0;">Student Tracking Portal</h3>
            <p style="color: var(--text-muted); font-size: 13px; line-height: 1.5; margin: 0;">Enrolled student account workspace matrices to directly monitor grade books, course logs, schedules, and active semesters.</p>
        </div>

        <div class="feature-card-node">
            <div class="feature-icon-wrapper"><i class="fa-solid fa-chalkboard-user"></i></div>
            <h3 style="font-size: 18px; margin: 0 0 10px 0;">Faculty Class Matrix</h3>
            <p style="color: var(--text-muted); font-size: 13px; line-height: 1.5; margin: 0;">Faculty desk environment layers supporting attendance sequences recording, grade tracking distributions, and academic planning tools.</p>
        </div>
    </section>

</body>
</html>