@extends('layouts.admin')

@section('title', 'Global Subscription Core Matrix')

@push('styles')
<style>
    .sub-table-container { padding: 0; overflow: hidden; border: 1px solid var(--border-smooth); box-shadow: var(--shadow-sm); width: 100%; background: var(--card-bg); border-radius: 20px; margin-top: 24px; }
    table { width: 100%; border-collapse: collapse; text-align: left; }
    th { padding: 18px 24px; font-size: 12px; color: var(--text-muted); font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; background: #fafafa; border-bottom: 1px solid var(--border-smooth); }
    td { padding: 18px 24px; font-size: 14px; border-bottom: 1px solid var(--border-smooth); color: #334155; vertical-align: middle; }
    
    .tier-badge { display: inline-flex; align-items: center; gap: 6px; font-size: 11px; font-weight: 700; padding: 4px 12px; border-radius: 30px; text-transform: uppercase; }
    .tier-badge.free { background: #f1f5f9; color: #475569; }
    .tier-badge.basic { background: #e0f2fe; color: #0369a1; }
    .tier-badge.premium { background: #f3e8ff; color: #6b21a8; }

    .status-dot { width: 8px; height: 8px; border-radius: 50%; display: inline-block; margin-right: 6px; }
    .status-active { background: #10b981; }
    .status-past_due { background: #f59e0b; }
    .status-cancelled { background: #ef4444; }
</style>
@endpush

@section('content')
    <div style="margin-bottom: 32px; display: flex; justify-content: space-between; align-items: center;">
        <div>
            <h2 style="font-size: 24px; font-weight: 800; color: var(--text-main); letter-spacing: -0.5px;">Ecosystem Subscriptions</h2>
            <p style="color: var(--text-muted); font-size: 14px; margin-top: 4px;">Monitor subscription tiers, billing cycles, and system allocations.</p>
        </div>
    </div>

    <!-- Subscriptions Data Matrix Table -->
    <div class="sub-table-container">
        <div style="overflow-x: auto;">
            <table>
                <thead>
				    <tr>
				        <th>Target Institution</th>
				        <th>Subscription Tier</th>
				        <th>Billing Status</th>
				        <th>Price Rate</th>
				        <th>Cycle Start</th>
				        <th>Renewal/End Date</th>
				        <th style="width: 160px; text-align: right;">Management Actions</th> <!-- ADD THIS -->
				    </tr>
				</thead>
                <tbody>
				    @forelse($subscriptions as $sub)
				        <tr>
				            <td style="font-weight: 700; color: var(--text-main);">
				                {{ $sub->school->name ?? 'Purged Workspace Instance' }}
				                <div style="font-size: 12px; font-weight: 500; color: var(--text-muted); margin-top: 2px;">
				                    {{ $sub->school->domain ?? 'No custom domain mapped' }}
				                </div>
				            </td>
				            <td>
				                <span class="tier-badge {{ $sub->tier }}">
				                    <i class="fa-solid fa-layer-group" style="font-size: 10px;"></i> {{ $sub->tier }}
				                </span>
				            </td>
				            <td>
				                <div style="display: flex; align-items: center; font-weight: 600; font-size: 13px;">
				                    <span class="status-dot status-{{ $sub->status }}"></span>
				                    {{ str_replace('_', ' ', ucfirst($sub->status)) }}
				                </div>
				            </td>
				            <td style="font-weight: 600; color: var(--text-main);">
				                ${{ number_format($sub->price, 2) }}<span style="font-size: 12px; color: var(--text-muted); font-weight: 400;">/mo</span>
				            </td>
				            <td style="color: #475569; font-size: 13px;">
				                {{ $sub->starts_at ? $sub->starts_at->format('M d, Y') : '—' }}
				            </td>
				            <td style="color: #475569; font-size: 13px; font-weight: 500;">
				                {{ $sub->ends_at ? $sub->ends_at->format('M d, Y') : '—' }}
				                @if($sub->ends_at && $sub->status === 'active')
				                    <div style="font-size: 11px; color: var(--text-muted); margin-top: 2px; font-weight: 400;">
				                        Renews {{ $sub->ends_at->diffForHumans() }}
				                    </div>
				                @endif
				            </td>
				            <!-- Action Management Selection Control Box -->
				            <td style="text-align: right;">
				                <form action="{{ route('superadmin.subscriptions.change_tier', $sub->id) }}" method="POST" style="display: inline-block;">
				                    @csrf
				                    @method('PUT')
				                    <select name="tier" onchange="this.form.submit()" style="padding: 6px 12px; font-size: 12px; font-weight: 600; border-radius: 8px; border: 1px solid var(--border-smooth); color: #475569; background: #ffffff; cursor: pointer; outline: none;">
				                        <option value="free" {{ $sub->tier === 'free' ? 'selected' : '' }}>Free Tier</option>
				                        <option value="basic" {{ $sub->tier === 'basic' ? 'selected' : '' }}>Basic Plan</option>
				                        <option value="premium" {{ $sub->tier === 'premium' ? 'selected' : '' }}>Premium Pro</option>
				                    </select>
				                </form>
				            </td>
				        </tr>
				    @empty
				        <tr>
				            <td colspan="7" style="text-align: center; padding: 64px; color: var(--text-muted); font-weight: 500;">
				                <i class="fa-solid fa-wallet" style="font-size: 32px; color: #cbd5e1; display: block; margin-bottom: 12px;"></i>
				                No subscription tracking entities found in database pipelines.
				            </td>
				        </tr>
				    @endforelse
				</tbody>
            </table>
        </div>

        @if($subscriptions->hasPages())
            <div style="padding: 24px; border-top: 1px solid var(--border-smooth); background: #fafafa;">
                {{ $subscriptions->links() }}
            </div>
        @endif
    </div>
@endsection