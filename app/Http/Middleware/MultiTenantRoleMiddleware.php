<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class MultiTenantRoleMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, ...$allowedRoles): Response
    {
        // 1. Force authentication step natively
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();

        // 2. Reject users whose current account state is set to inactive
        if ($user->status !== 'active') {
            Auth::logout();
            return redirect()->route('login')->withErrors(['email' => 'Your account has been deactivated.']);
        }

        // 3. Match authenticated user types against the route-specific allowed roles array
        if (in_array($user->user_type, $allowedRoles)) {
            return $next($request);
        }

        // 4. Abort cleanly if an authorized entity tries crossing tenants out of scope
        abort(403, 'Unauthorized access to this dashboard zone.');
    }
}