@extends('layouts.admin')

@section('title', 'Global Finance & Revenue Overview')

@section('content')
<div style="max-width: 1200px; margin: 0 auto;">
    
    <!-- Header Block -->
    <div style="margin-bottom: 32px;">
        <h2 style="font-size: 24px; font-weight: 800; color: var(--text-main); letter-spacing: -0.5px; margin: 0 0 4px 0;">Global Finance & Metrics</h2>
        <p style="font-size: 14px; color: var(--text-muted); margin: 0;">Monitor platform health, track monthly recurring cash flows, and inspect top-tier transactions.</p>
    </div>

    <!-- Financial Performance Metric Cards Matrix -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 24px; margin-bottom: 32px;">
        
        <!-- Card 1: MRR -->
        <div style="background: var(--card-bg); border: 1px solid var(--border-smooth); border-radius: 16px; padding: 24px; box-shadow: var(--shadow-sm);">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px;">
                <span style="font-size: 14px; font-weight: 600; color: var(--text-muted);">Monthly Recurring Revenue</span>
                <div style="background: #eef2ff; color: #4f46e5; border-radius: 8px; width: 36px; height: 36px; display: flex; align-items: center; justify-content: center;">
                    <i class="fa-solid fa-money-bill-trend-up"></i>
                </div>
            </div>
            <h3 style="font-size: 28px; font-weight: 800; color: var(--text-main); margin: 0 0 4px 0;">${{ number_format($metrics['mrr'], 2) }}</h3>
            <span style="font-size: 12px; color: #166534; font-weight: 600; background: #dcfce7; padding: 2px 8px; border-radius: 9999px;">
                <i class="fa-solid fa-arrow-up" style="margin-right: 2px;"></i> +{{ $metrics['growth_rate'] }}% m/m
            </span>
        </div>

        <!-- Card 2: ARR -->
        <div style="background: var(--card-bg); border: 1px solid var(--border-smooth); border-radius: 16px; padding: 24px; box-shadow: var(--shadow-sm);">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px;">
                <span style="font-size: 14px; font-weight: 600; color: var(--text-muted);">Annual Run Rate</span>
                <div style="background: #f0fdf4; color: #16a34a; border-radius: 8px; width: 36px; height: 36px; display: flex; align-items: center; justify-content: center;">
                    <i class="fa-solid fa-vault"></i>
                </div>
            </div>
            <h3 style="font-size: 28px; font-weight: 800; color: var(--text-main); margin: 0 0 4px 0;">${{ number_format($metrics['arr'], 2) }}</h3>
            <span style="font-size: 12px; color: var(--text-muted);">Estimated run-rate capacity</span>
        </div>

        <!-- Card 3: Active Paying Nodes -->
        <div style="background: var(--card-bg); border: 1px solid var(--border-smooth); border-radius: 16px; padding: 24px; box-shadow: var(--shadow-sm);">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px;">
                <span style="font-size: 14px; font-weight: 600; color: var(--text-muted);">Premium Subscriptions</span>
                <div style="background: #fdf2f8; color: #db2777; border-radius: 8px; width: 36px; height: 36px; display: flex; align-items: center; justify-content: center;">
                    <i class="fa-solid fa-circle-nodes"></i>
                </div>
            </div>
            <h3 style="font-size: 28px; font-weight: 800; color: var(--text-main); margin: 0 0 4px 0;">{{ $metrics['active_subscriptions'] }}</h3>
            <span style="font-size: 12px; color: var(--text-muted);">Active institution clusters</span>
        </div>

    </div>

    <!-- Live Transactions & Ledger Track Section -->
    <div style="background: var(--card-bg); border: 1px solid var(--border-smooth); border-radius: 20px; box-shadow: var(--shadow-sm); overflow: hidden;">
        <div style="padding: 24px; border-bottom: 1px solid var(--border-smooth); display: flex; justify-content: space-between; align-items: center;">
            <div>
                <h4 style="font-size: 16px; font-weight: 700; color: var(--text-main); margin: 0 0 2px 0;">Recent Subscription Pipelines</h4>
                <p style="font-size: 13px; color: var(--text-muted); margin: 0;">Real-time incoming cluster payments and node conversions.</p>
            </div>
            <button style="background: transparent; border: 1px solid var(--border-smooth); color: var(--text-main); font-size: 13px; font-weight: 600; padding: 8px 16px; border-radius: 8px; cursor: pointer;">
                <i class="fa-solid fa-download" style="margin-right: 6px;"></i> Export CSV
            </button>
        </div>

        <!-- Ledger Table Structure -->
        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse; text-align: left;">
                <thead>
                    <tr style="background: #fafafa; border-bottom: 1px solid var(--border-smooth);">
                        <th style="padding: 16px 24px; font-size: 13px; font-weight: 700; color: var(--text-muted);">Institution Tenant</th>
                        <th style="padding: 16px 24px; font-size: 13px; font-weight: 700; color: var(--text-muted);">Subscription Plan</th>
                        <th style="padding: 16px 24px; font-size: 13px; font-weight: 700; color: var(--text-muted);">Pricing Period</th>
                        <th style="padding: 16px 24px; font-size: 13px; font-weight: 700; color: var(--text-muted);">Deployment Status</th>
                        <th style="padding: 16px 24px; font-size: 13px; font-weight: 700; color: var(--text-muted); text-align: right;">Amount</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transactions as $tx)
                        <tr style="border-bottom: 1px solid var(--border-smooth); font-size: 14px;">
                            <td style="padding: 16px 24px; font-weight: 600; color: var(--text-main);">
                                {{ $tx->school->name ?? 'Unknown Node' }}
                            </td>
                            <td style="padding: 16px 24px; color: var(--text-main);">
                                <span style="background: #eff6ff; color: #2563eb; padding: 4px 10px; border-radius: 6px; font-size: 12px; font-weight: 600;">
                                    {{ ucfirst($tx->tier ?? 'Premium') }}
                                </span>
                            </td>
                            <td style="padding: 16px 24px; color: var(--text-muted);">
                                {{ ucfirst($tx->billing_cycle ?? 'Monthly') }}
                            </td>
                            <td style="padding: 16px 24px;">
                                <span style="color: #166534; background: #dcfce7; font-size: 12px; font-weight: 600; padding: 4px 8px; border-radius: 6px; display: inline-flex; align-items: center; gap: 4px;">
                                    <span style="width: 6px; height: 6px; background: #22c55e; border-radius: 50%;"></span> Active
                                </span>
                            </td>
                            <td style="padding: 16px 24px; font-weight: 700; color: var(--text-main); text-align: right;">
                                ${{ number_format($tx->price ?? 0.00, 2) }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="padding: 32px; text-align: center; color: var(--text-muted); font-size: 14px;">
                                <i class="fa-solid fa-inbox" style="display: block; font-size: 24px; margin-bottom: 8px; color: #cbd5e1;"></i>
                                No recent premium transactional activity detected.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection