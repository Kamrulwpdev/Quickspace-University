<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\SystemSetting;
use Symfony\Component\HttpFoundation\Response;

class CheckFreeTierMaintenance
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // 1. Check if the global free tier maintenance mode switch is turned on
        if (SystemSetting::get('maintenance_mode_free_tier', '0') == '1') {
            
            // 2. Identify if the current acting tenant is on the free tier
            // (Adjust this line to match how your app detects the current active school/tenant)
            $currentSchool = $request->user()?->school ?? session('current_school'); 

            if ($currentSchool && $currentSchool->subscription?->tier === 'free') {
                // Return a beautiful inline message or abort with a 503 error page
                abort(503, 'This platform instance is under scheduled infrastructure optimizations. Back online shortly!');
            }
        }

        return $next($request);
    }
}