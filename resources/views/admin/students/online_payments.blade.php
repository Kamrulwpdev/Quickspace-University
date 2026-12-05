@extends('layouts.admin') {{-- Replace with your base admin layout path --}}

@section('content')
<div style="padding: 24px;">
    <!-- Header Block -->
    <div style="margin-bottom: 24px;">
        <h2 style="font-size: 24px; font-weight: 700; color: #1e293b; margin: 0 0 4px 0;">Online Student Payments Ledger</h2>
        <p style="color: #64748b; font-size: 14px; margin: 0;">Review verified digital collections and settlement statuses matching student portals.</p>
    </div>

    <!-- Main Data Grid Wrapper Card -->
    <div style="background: #ffffff; border-radius: 8px; border: 1px solid #e2e8f0; box-shadow: 0 1px 3px rgba(0,0,0,0.05); overflow: hidden;">
        <div style="width: 100%; overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 14px;">
                <thead>
                    <tr style="background-color: #f8fafc; border-bottom: 1px solid #e2e8f0;">
                        <th style="padding: 12px 16px; font-weight: 600; color: #475569;">Statement Reference</th>
                        <th style="padding: 12px 16px; font-weight: 600; color: #475569;">Student ID / Name</th>
                        <th style="padding: 12px 16px; font-weight: 600; color: #475569;">Term Scope</th>
                        <th style="padding: 12px 16px; font-weight: 600; color: #475569;">Issue/Payment Date</th>
                        <th style="padding: 12px 16px; font-weight: 600; color: #475569;">Total Paid</th>
                        <th style="padding: 12px 16px; font-weight: 600; color: #475569;">Settlement Status</th>
                        <th style="padding: 12px 16px; font-weight: 600; color: #475569; text-align: right;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($payments as $payment)
                        <tr style="border-bottom: 1px solid #f1f5f9; transition: background-color 0.2s;" onmouseover="this.style.backgroundColor='#f8fafc'" onmouseout="this.style.backgroundColor='transparent'">
                            <td style="padding: 16px; font-weight: 600; color: #0f172a;">
                                {{ $payment->invoice_number }}
                            </td>
                            <td style="padding: 16px;">
                                <div style="display: flex; flex-direction: column;">
                                    <span style="font-weight: 600; color: #1e293b;">{{ $payment->user->name ?? 'System User' }}</span>
                                    <span style="font-size: 12px; color: #64748b; text-transform: uppercase; margin-top: 2px;">UID-{{ $payment->user_id }}</span>
                                </div>
                            </td>
                            <td style="padding: 16px; color: #334155;">Active Term Scope</td>
                            <td style="padding: 16px; color: #334155;">{{ $payment->updated_at->format('M d, Y') }}</td>
                            <td style="padding: 16px;">
                                <span style="font-weight: 700; color: #16a34a;">৳{{ number_format($payment->total_amount, 2) }}</span>
                            </td>
                            <td style="padding: 16px;">
                                <span style="display: inline-block; padding: 4px 8px; font-size: 12px; font-weight: 600; color: #16a34a; background-color: #dcfce7; border-radius: 4px; text-transform: capitalize;">
                                    {{ $payment->status }}
                                </span>
                            </td>
                            <td style="padding: 16px; text-align: right;">
                                <a href="{{ route('admin.invoices.show', $payment->id) }}" style="display: inline-block; padding: 6px 12px; font-size: 13px; font-weight: 500; color: #ffffff; background-color: #4f46e5; border-radius: 6px; text-decoration: none; transition: background-color 0.2s;" onmouseover="this.style.backgroundColor='#4338ca'" onmouseout="this.style.backgroundColor='#4f46e5'">
                                    View Details
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="padding: 48px; text-align: center; color: #64748b;">
                                <div style="font-size: 14px;">No online statement payments found matching ledger matrices.</div>
                            </td>
                        </tr>
                    @endempty
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection