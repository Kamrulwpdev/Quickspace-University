<header class="top-bar" style="display: flex; justify-content: space-between; align-items: center; padding: 16px 24px; background: #ffffff; border-bottom: 1px solid #e2e8f0;">
    <div class="search-box">
        <i class="fa-solid fa-magnifying-glass"></i>
        <input type="text" placeholder="Quick search tenants, domains, status...">
    </div>
    
    <div class="user-profile-widget" style="display: flex; align-items: center; gap: 20px;">
        
        <!-- SLEEK NOTIFICATION BELL DROPDOWN -->
        @php
    $user = Auth::user();
    
    if ($user) {
        // 1. Attempt to get notifications standardly via Eloquent
        $notifications = $user->unreadNotifications;

        // 2. Fallback: If Eloquent returns empty, pull rows by checking both class types explicitly
        if ($notifications->isEmpty()) {
            $rawRows = DB::table('notifications')
                ->where('notifiable_id', $user->id)
                ->where(function($query) {
                    $query->where('notifiable_type', 'App\Models\User')
                          ->orWhere('notifiable_type', 'App\User');
                })
                ->whereNull('read_at')
                ->latest()
                ->get();

            // Convert raw array rows back into real Notification items so Blade functions work perfectly
            $notifications = \Illuminate\Notifications\DatabaseNotification::hydrate($rawRows->toArray());
        }
    } else {
        $notifications = collect();
    }

    $isAdmin = $user && in_array(strtolower($user->user_type), ['admin', 'super_admin', 'school_admin']);
@endphp

        <div id="notification-dropdown-wrapper" style="position: relative;">
            <button id="notification-bell-btn" style="background: none; border: none; cursor: pointer; position: relative; padding: 8px; color: #64748b; font-size: 20px; display: flex; align-items: center; justify-content: center; transition: color 0.2s;">
                🔔
                @if($notifications->count() > 0)
                    <span style="position: absolute; top: 4px; right: 4px; background: #ef4444; color: white; font-size: 10px; font-weight: 700; min-width: 16px; height: 16px; border-radius: 50%; display: flex; align-items: center; justify-content: center; border: 2px solid #ffffff; padding: 2px;">
                        {{ $notifications->count() }}
                    </span>
                @endif
            </button>

            <!-- Dropdown Menu -->
            <div id="notification-menu" style="display: none; position: absolute; right: 0; top: 100%; margin-top: 8px; width: 320px; background: white; border: 1px solid #e2e8f0; border-radius: 12px; box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1); z-index: 1000; padding: 16px;">
                <h3 style="margin: 0 0 12px 0; font-size: 14px; font-weight: 700; color: #1e293b;">
                    {{ $isAdmin ? 'System Notifications' : 'Student Portal Alerts' }}
                </h3>

                <div style="display: flex; flex-direction: column; gap: 8px; max-height: 280px; overflow-y: auto;">
                    @forelse($notifications as $notification)
                        @php 
                            // Ensure data field is safely decoded whether it comes as an array or JSON string
                            $data = is_array($notification->data) ? $notification->data : json_decode($notification->data, true);
                        @endphp
                        <div style="background: #f8fafc; border-left: 4px solid {{ $isAdmin ? '#4f46e5' : '#10b981' }}; padding: 10px; border-radius: 0 8px 8px 0; display: flex; flex-direction: column; gap: 4px;">
                            <p style="margin: 0; font-size: 13px; font-weight: 600; color: #1e293b; line-height: 1.4;">
                                {{ $data['message'] ?? 'Update received.' }}
                            </p>
                            @if(isset($data['amount']))
                                <span style="font-size: 11px; color: #64748b;">Amount: ৳{{ number_format($data['amount'], 2) }}</span>
                            @endif
                            <span style="font-size: 10px; color: #94a3b8; text-align: right;">{{ $notification->created_at->diffForHumans() }}</span>
                        </div>
                    @empty
                        <p style="margin: 0; font-size: 12px; color: #94a3b8; text-align: center; padding: 16px 0;">No active alerts found.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- User Profile Information -->
        <div class="profile-card" style="display: flex; align-items: center; gap: 12px;">
            <div class="profile-info" style="text-align: right;">
                <p class="profile-name" style="font-weight: 700; color: #1e293b; margin: 0; font-size: 14px;">{{ Auth::user()->name }}</p>
                <p class="profile-role" style="font-size: 11px; color: #6b7280; margin: 2px 0 0 0; font-weight: 600; text-transform: uppercase; letter-spacing: 0.3px;">
                    @if(Auth::user()->user_type === 'super_admin')
                        Global Master Admin
                    @elseif(Auth::user()->user_type === 'school_admin')
                        School Administrator
                    @elseif(Auth::user()->user_type === 'student')
                        Enrolled Student
                    @else
                        {{ ucfirst(str_replace('_', ' ', Auth::user()->user_type)) }}
                    @endif
                </p>
            </div>
            
            <div class="avatar" style="display: flex; align-items: center; justify-content: center; overflow: hidden; border-radius: 50%; width: 38px; height: 38px; background: #e0e7ff; border: 2px solid #ffffff; box-shadow: 0 0 0 1px #e2e8f0;">
                @if(Auth::user()->avatar)
                    <img src="{{ asset('storage/' . Auth::user()->avatar) }}" style="width: 100%; height: 100%; object-fit: cover;">
                @else
                    <span style="text-transform: uppercase; font-weight: 800; font-size: 13px; color: #4f46e5;">{{ Str::limit(Auth::user()->name, 2, '') }}</span>
                @endif
            </div>
        </div>
    </div>
</header>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const bellBtn = document.getElementById('notification-bell-btn');
        const menu = document.getElementById('notification-menu');
        const wrapper = document.getElementById('notification-dropdown-wrapper');

        if (bellBtn && menu) {
            bellBtn.addEventListener('click', function (e) {
                e.stopPropagation();
                const isHidden = menu.style.display === 'none' || menu.style.display === '';
                menu.style.display = isHidden ? 'block' : 'none';
            });

            document.addEventListener('click', function (e) {
                if (wrapper && !wrapper.contains(e.target)) {
                    menu.style.display = 'none';
                }
            });
        }
    });
</script>