@extends('layouts.admin')

@section('content')
<div style="padding: 24px; max-width: 1400px; margin: 0 auto; font-family: 'Inter', system-ui, -apple-system, sans-serif;">
    
    <!-- Title Section -->
    <div style="margin-bottom: 28px;">
        <h2 style="font-size: 24px; font-weight: 800; color: #1e293b; margin: 0; letter-spacing: -0.5px;">Tuition & Financial Ledger</h2>
        <p style="color: #64748b; font-size: 14px; margin: 4px 0 0 0; font-weight: 500;">Review your generated term statements, transactional billing histories, and outstanding fee accounts.</p>
    </div>

    <!-- Overview Statement Stats Dashboard Summary widgets -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 20px; margin-bottom: 28px;">
        <div style="background: #ffffff; border: 1px solid #e2e8f0; padding: 20px; border-radius: 16px;">
            <span style="font-size: 12px; font-weight: 600; color: #64748b;">Total Outstanding Balance</span>
            <h3 style="font-size: 24px; font-weight: 800; color: #ef4444; margin: 8px 0 0 0;">
                ৳{{ number_format($invoices->where('status', 'unpaid')->sum('total_amount'), 2) }}
            </h3>
        </div>
        <div style="background: #ffffff; border: 1px solid #e2e8f0; padding: 20px; border-radius: 16px;">
            <span style="font-size: 12px; font-weight: 600; color: #64748b;">Total Paid to Date</span>
            <h3 style="font-size: 24px; font-weight: 800; color: #10b981; margin: 8px 0 0 0;">
                ৳{{ number_format($invoices->where('status', 'paid')->sum('total_amount'), 2) }}
            </h3>
        </div>
    </div>

    <!-- Invoice Records Ledger Table System Layout -->
    <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 16px; overflow: hidden; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.02);">
        <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 14px;">
            <thead>
                <tr style="background: #f8fafc; border-bottom: 1px solid #e2e8f0;">
                    <th style="padding: 16px 20px; font-weight: 700; color: #475569;">Statement Reference</th>
                    <th style="padding: 16px 20px; font-weight: 700; color: #475569;">Issue Date</th>
                    <th style="padding: 16px 20px; font-weight: 700; color: #475569;">Total Cost</th>
                    <th style="padding: 16px 20px; font-weight: 700; color: #475569;">Settlement Status</th>
                    <th style="padding: 16px 20px; font-weight: 700; color: #475569; text-align: right;">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($invoices as $invoice)
                    <tr style="border-bottom: 1px solid #f1f5f9; transition: background 0.2s;">
                        <td style="padding: 16px 20px; font-weight: 700; color: #1e293b;">{{ $invoice->invoice_number }}</td>
                        <td style="padding: 16px 20px; color: #64748b;">{{ $invoice->created_at->format('M d, Y') }}</td>
                        <td style="padding: 16px 20px; font-weight: 700; color: #1e293b;">৳{{ number_format($invoice->total_amount, 2) }}</td>
                        <td style="padding: 16px 20px;">
                            @if($invoice->status === 'paid')
                                <span style="background: #d1fae5; color: #065f46; font-size: 12px; font-weight: 700; padding: 4px 8px; border-radius: 6px;">Paid</span>
                            @else
                                <span style="background: #fee2e2; color: #991b1b; font-size: 12px; font-weight: 700; padding: 4px 8px; border-radius: 6px;">Unpaid</span>
                            @endif
                        </td>
                        <td style="padding: 16px 20px; text-align: right;">
                            <a href="{{ route('student.ledger.show', $invoice->id) }}" style="display: inline-block; background: #4f46e5; color: white; text-decoration: none; padding: 6px 14px; border-radius: 8px; font-size: 12px; font-weight: 600; transition: background 0.2s;">
                                View Details
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="padding: 40px 20px; text-align: center; color: #94a3b8; font-weight: 500;">
                            No financial record statements generated on this account footprint yet.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection