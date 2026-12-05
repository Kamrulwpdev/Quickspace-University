@extends('layouts.admin')

@section('content')
<!-- PRINT STYLING CONTROL LAYER -->
<style>
    @media print {
        /* 1. Hide the outer admin layout panels completely */
        .sidebar, 
        .navbar, 
        .top-nav,
        .no-print,
        aside,
        nav,
        header,
        footer,
        a[href*="ledger"] { 
            display: none !important; 
        }

        /* 2. Reset core containers so the document centers naturally on the paper sheet */
        body, 
        main, 
        .main-content, 
        .content-wrapper {
            background: #ffffff !important;
            margin: 0 !important;
            padding: 0 !important;
            display: block !important;
            width: 100% !important;
        }

        /* 3. Lock the outer receipt shell dimension exactly to match the target image card layout */
        .printable-invoice-area {
            display: block !important;
            width: 650px !important;
            max-width: 650px !important;
            margin: 30px auto !important;
            padding: 40px !important;
            background: #ffffff !important;
            border: 1px solid #e2e8f0 !important;
            border-radius: 20px !important;
            box-shadow: none !important;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }

        /* 4. Enforce vertical stacking for the items and lower layout components */
        .lower-layout-wrapper {
            display: block !important;
            width: 100% !important;
        }

        /* 5. Stretch both internal data layout panels to 100% full width to follow the layout sequence */
        .transaction-info-box,
        .grand-total-box {
            width: 100% !important;
            max-width: 100% !important;
            box-sizing: border-box !important;
            margin-bottom: 20px !important;
        }

        /* 6. Keep layout rows properly operating flex alignments */
        .flex-row-print {
            display: flex !important;
            justify-content: space-between !important;
            align-items: center !important;
        }

        /* 7. Ensure backgrounds render properly across modern printing engines */
        .printable-invoice-area div[style*="background"],
        .row-bg {
            background-color: #f8fafc !important;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }
    }
</style>

<div style="padding: 24px; max-width: 900px; margin: 0 auto; font-family: 'Inter', system-ui, -apple-system, sans-serif;">
    
    <!-- Navigation Back Link (Hidden on Print) -->
    <a href="{{ route('student.ledger.index') }}" class="no-print" style="color: #4f46e5; font-size: 14px; text-decoration: none; font-weight: 600; display: inline-flex; align-items: center; margin-bottom: 20px;">
        ← Back to Ledger Overview
    </a>

    <!-- Invoice Sheet Shell -->
    <div class="printable-invoice-area" style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 20px; padding: 40px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.02);">
        
        <!-- Sheet Header Branding descriptor -->
        <div class="flex-row-print" style="display: flex; justify-content: space-between; align-items: flex-start; border-bottom: 2px solid #f1f5f9; padding-bottom: 24px; margin-bottom: 30px;">
            <div>
                <h3 style="font-size: 28px; font-weight: 900; color: #1e293b; margin: 0; letter-spacing: -0.5px;">STATEMENT</h3>
                <span style="color: #64748b; font-size: 14px; font-weight: 500;">Ref: {{ $invoice->invoice_number }}</span>
            </div>
            
            <div style="text-align: right;">
                @if($invoice->status === 'paid')
                    <span style="color: #1e293b; font-size: 14px; font-weight: 800; display: inline-block; margin-bottom: 4px;">PAID</span>
                    
                    <!-- Print Receipt Link (Hidden on Print) -->
                    <div class="no-print" style="margin-top: 4px;">
                        <a href="#" onclick="window.print(); return false;" style="background: #4f46e5; color: white; padding: 8px 14px; border-radius: 8px; font-size: 13px; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; transition: background 0.2s;">
                            📄 Print Receipt
                        </a>
                    </div>
                @else
                    <span style="background: #fee2e2; color: #991b1b; font-size: 14px; font-weight: 800; padding: 6px 14px; border-radius: 8px; display: inline-block; margin-bottom: 8px;">UNPAID</span>
                    
                    <!-- Payment Trigger Mechanism (Hidden on Print) -->
                    <div class="no-print">
                        <form action="{{ route('student.invoice.pay.simulate', $invoice->id) }}" method="POST" style="display: inline-block;">
                            @csrf
                            <button type="submit" style="background: #10b981; color: white; border: none; padding: 10px 16px; border-radius: 8px; font-weight: 600; cursor: pointer; display: inline-flex; align-items: center; gap: 8px; transition: background 0.2s;">
                                📟 Pay Fees Now (Simulate)
                            </button>
                        </form>
                    </div>
                @endif
                <p style="margin: 6px 0 0 0; font-size: 12px; color: #64748b;">Issued: {{ $invoice->created_at->format('M d, Y') }}</p>
            </div>
        </div>

        <!-- Itemized Course Selections Listing Breakdown -->
        <h4 style="font-size: 13px; font-weight: 800; color: #475569; text-transform: uppercase; letter-spacing: 0.5px; margin: 0 0 14px 0;">Registered Course Itemization</h4>
        
        <div style="border: 1px solid #e2e8f0; border-radius: 12px; overflow: hidden; margin-bottom: 24px;">
            @foreach($invoice->items as $item)
                <div class="row-bg flex-row-print" style="display: flex; justify-content: space-between; align-items: center; padding: 20px 24px; background: #f8fafc; border-bottom: {{ !$loop->last ? '1px solid #e2e8f0' : 'none' }};">
                    <div style="max-width: 75%;">
                        <strong style="font-size: 14px; color: #1e293b; line-height: 1.5; display: block;">{{ $item->name }}</strong>
                    </div>
                    <span style="font-size: 15px; font-weight: 700; color: #1e293b;">৳{{ number_format($item->amount, 2) }}</span>
                </div>
            @endforeach
        </div>

        <!-- Lower Section Stack Wrapper Layer -->
        <div class="lower-layout-wrapper" style="display: flex; flex-direction: column; gap: 24px;">
            
            <!-- Audit Log Footprint Block -->
            @if($invoice->status === 'paid')
                <div class="transaction-info-box row-bg" style="width: 100%; padding: 20px 24px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 14px; box-sizing: border-box;">
                    <h5 style="margin: 0 0 14px 0; font-size: 13px; font-weight: 800; color: #475569; text-transform: uppercase; letter-spacing: 0.5px;">Transaction Settlement Info</h5>
                    <table style="width: 100%; font-size: 14px; color: #334155; border-collapse: collapse;">
                        <tr style="border-bottom: 1px solid #f1f5f9;">
                            <td style="padding: 8px 0; color: #64748b;">Method:</td>
                            <td style="padding: 8px 0; font-weight: 600; text-align: right; color: #1e293b;">Simulated Gateway</td>
                        </tr>
                        <tr style="border-bottom: 1px solid #f1f5f9;">
                            <td style="padding: 8px 0; color: #64748b;">Status:</td>
                            <td style="padding: 8px 0; font-weight: 700; color: #1e293b; text-align: right;">Success (Settled)</td>
                        </tr>
                        <tr>
                            <td style="padding: 8px 0; color: #64748b;">Updated:</td>
                            <td style="padding: 8px 0; font-weight: 600; text-align: right; color: #1e293b;">{{ $invoice->updated_at->format('M d, Y h:i A') }}</td>
                        </tr>
                    </table>
                </div>
            @endif

            <!-- Grand Total Summary Banner Component -->
            <div class="grand-total-box row-bg flex-row-print" style="width: 100%; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 14px; padding: 20px 24px; display: flex; justify-content: space-between; align-items: center; box-sizing: border-box;">
                <span style="font-size: 14px; font-weight: 700; color: #475569;">Grand Total:</span>
                <strong style="font-size: 22px; color: #475569; font-weight: 900;">৳{{ number_format($invoice->total_amount, 2) }}</strong>
            </div>
            
        </div>
    </div>
</div>
@endsection