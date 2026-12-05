<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        // 1. Get the authenticated user instance
        $user = Auth::user();

        // 2. Dynamically determine the destination path based on their SaaS subscription tier/role
        if ($user->user_type === 'super_admin') {
            return redirect()->intended(route('superadmin.dashboard', absolute: false));
        }

        if ($user->user_type === 'admin') {
            return redirect()->intended(route('admin.dashboard', absolute: false));
        }

        if ($user->user_type === 'applicant') {
            return redirect()->intended(route('admissions.portal.dashboard', absolute: false));
        }

        // Catch-all fallback default if a generic dashboard route is defined in tenant.php
        return redirect()->intended('/dashboard');
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
