<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SaaS Control Console') - SchoolHub</title>
    
    <!-- Premium Fonts & Icons -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Core Chart.js in Head to Prevent Load Race Conditions -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <style>
        :root {
            --bg-surface: #f8fafc;
            --sidebar-bg: #0f172a; /* Deep Slate Sidebar for Premium Contrast */
            --card-bg: #ffffff;
            --text-main: #0f172a;
            --text-muted: #64748b;
            --accent: #4f46e5; /* Modern Indigo */
            --accent-light: #eef2ff;
            --border-smooth: #f1f5f9;
            --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
            --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -2px rgba(0, 0, 0, 0.05);
            --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.05), 0 4px 6px -4px rgba(0, 0, 0, 0.05);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Plus Jakarta Sans', sans-serif; }
        body { background: var(--bg-surface); color: var(--text-main); display: flex; min-height: 100vh; overflow: hidden; }

        /* Premium Sidebar Framework */
        .sidebar { width: 280px; background: var(--sidebar-bg); padding: 32px 24px; display: flex; flex-direction: column; height: 100vh; position: relative; }
        .logo-area { display: flex; align-items: center; gap: 12px; margin-bottom: 40px; text-decoration: none; }
        .logo-icon { width: 36px; height: 36px; background: linear-gradient(135deg, #6366f1, #4f46e5); color: #fff; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 18px; box-shadow: 0 4px 12px rgba(79, 70, 229, 0.3); }
        .logo-text { font-size: 20px; font-weight: 800; color: #ffffff; letter-spacing: -0.5px; }
        
        .menu-section { margin-bottom: 32px; }
        .menu-title { font-size: 11px; text-transform: uppercase; letter-spacing: 1.5px; color: #475569; font-weight: 700; margin-bottom: 16px; padding-left: 12px; }
        .menu-item { display: flex; align-items: center; gap: 14px; padding: 12px 16px; color: #94a3b8; text-decoration: none; border-radius: 12px; font-weight: 600; font-size: 14px; margin-bottom: 6px; transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1); }
        .menu-item i { font-size: 16px; transition: transform 0.2s; width: 20px; text-align: center; }
        .menu-item:hover { color: #ffffff; background: rgba(255, 255, 255, 0.04); }
        .menu-item:hover i { transform: translateX(2px); }
        .menu-item.active { background: var(--accent); color: #ffffff; box-shadow: 0 4px 12px rgba(79, 70, 229, 0.25); }
        .menu-item.active i { color: #ffffff; }
        .menu-item.logout-btn { margin-top: auto; color: #f87171; background: rgba(248, 113, 113, 0.05); }
        .menu-item.logout-btn:hover { background: #ef4444; color: #ffffff; }

        /* Main Workspace Content Framework */
        .main-content { flex: 1; display: flex; flex-direction: column; height: 100vh; overflow: hidden; }
        
        /* Premium Floating Top Navbar */
        .top-bar { height: 88px; background: #ffffff; border-bottom: 1px solid var(--border-smooth); display: flex; justify-content: space-between; align-items: center; padding: 0 40px; flex-shrink: 0; }
        .search-box { width: 320px; position: relative; }
        .search-box i { position: absolute; left: 16px; top: 50%; transform: translateY(-50%); color: var(--text-muted); font-size: 14px; }
        .search-box input { width: 100%; padding: 12px 16px 12px 46px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; font-size: 14px; font-weight: 500; outline: none; transition: all 0.2s; color: var(--text-main); }
        .search-box input:focus { border-color: var(--accent); background: #ffffff; box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.1); }
        
        .user-profile-widget { display: flex; align-items: center; gap: 24px; }
        .icon-bell-wrapper { position: relative; }
        .icon-bell { width: 44px; height: 44px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; display: flex; align-items: center; justify-content: center; cursor: pointer; color: #475569; font-size: 16px; transition: all 0.2s; }
        .icon-bell:hover { background: #edf2f7; color: var(--text-main); }
        .bell-badge { position: absolute; top: -2px; right: -2px; width: 8px; height: 8px; background: #ef4444; border-radius: 50%; border: 2px solid #ffffff; }
        
        .profile-card { display: flex; align-items: center; gap: 14px; padding-left: 24px; border-left: 1px solid #e2e8f0; }
        .profile-info { text-align: left; }
        .profile-name { font-size: 14px; font-weight: 700; color: var(--text-main); }
        .profile-role { font-size: 12px; color: var(--text-muted); font-weight: 500; margin-top: 1px; }
        .avatar { width: 44px; height: 44px; background: linear-gradient(135deg, #e0e7ff, #c7d2fe); color: var(--accent); border-radius: 12px; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 14px; }

        .workspace-scrollable { flex: 1; padding: 40px; overflow-y: auto; }
        @stack('styles')
    </style>
</head>
<body>

    @include('partials.sidebar')

    <main class="main-content">
        @include('partials.header')
        
        <div class="workspace-scrollable">
            @yield('content')
        </div>
    </main>

    @stack('scripts')
</body>
</html>