<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Subscription;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FinanceController extends Controller
{
    /**
     * Display a comprehensive macro financial overview of the SaaS ecosystem.
     */
    public function index(): View
    {
        // 1. Calculate live aggregate metrics from active paid layers
        $activePaidSubscriptions = Subscription::where('status', 'active')
            ->where('tier', '!=', 'free');

        $mrr = (float) $activePaidSubscriptions->sum('price');
        $arr = $mrr * 12;
        $premiumCount = $activePaidSubscriptions->count();

        // Hardcoded baseline parameter for UI metric visual growth trail
        $growthRate = 14.2; 

        $metrics = [
            'mrr' => $mrr,
            'arr' => $arr,
            'active_subscriptions' => $premiumCount,
            'growth_rate' => $growthRate,
        ];

        // 2. Fetch recent ledger tracking entities bundled with target node contexts
        $transactions = Subscription::with('school')
            ->where('status', 'active')
            ->latest()
            ->take(10)
            ->get();

        return view('superadmin.finance', compact('metrics', 'transactions'));
    }
}