<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Receipt_{{ $transaction->reference_no ?? $transaction->id }}</title>
    <style>
        body { font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; color: #334155; margin: 0; padding: 40px; background: #fff; line-height: 1.5; font-size: 14px; }
        .receipt-wrapper { max-width: 800px; margin: 0 auto; border: 1px solid #e2e8f0; padding: 40px; border-radius: 8px; position: relative; }
        
        /* Control Bar styling for on-screen usage */
        .no-print-bar { display: flex; justify-content: space-between; align-items: center; background: #f8fafc; border: 1px solid #e2e8f0; padding: 12px 24px; border-radius: 8px; margin-bottom: 30px; }
        .print-btn { background: #4f46e5; color: white; border: none; padding: 8px 16px; border-radius: 6px; font-weight: bold; cursor: pointer; text-decoration: none; font-size: 13px; }
        
        .header-layout { display: flex; justify-content: space-between; align-items: flex-start; border-bottom: 2px solid #f1f5f9; padding-bottom: 24px; margin-bottom: 30px; }
        .institution-title { font-size: 24px; font-weight: 800; color: #0f172a; margin: 0; letter-spacing: -0.5px; }
        .receipt-badge { background: #ecfdf5; color: #10b981; font-weight: 800; text-transform: uppercase; font-size: 12px; padding: 6px 12px; border-radius: 4px; letter-spacing: 1px; display: inline-block; }
        
        .meta-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 40px; margin-bottom: 40px; }
        .section-title { font-size: 11px; font-weight: 700; text-transform: uppercase; color: #64748b; margin-bottom: 8px; letter-spacing: 0.5px; }
        
        .item-table { width: 100%; border-collapse: collapse; margin-bottom: 40px; }
        .item-table th { background: #f8fafc; border-bottom: 1px solid #cbd5e1; padding: 12px; text-align: left; font-size: 11px; text-transform: uppercase; color: #64748b; font-weight: 700; }
        .item-table td { padding: 16px 12px; border-bottom: 1px solid #f1f5f9; font-size: 14px; color: #334155; }
        
        .totals-block { display: flex; flex-direction: column; align-items: flex-end; gap: 8px; margin-bottom: 60px; }
        .total-row { display: flex; width: 300px; justify-content: space-between; font-size: 14px; }
        
        .footer-signature-block { display: flex; justify-content: space-between; align-items: flex-end; margin-top: 60px; border-top: 1px dashed #cbd5e1; padding-top: 30px; }

        /* CSS Print Directive Overrides */
        @media print {
            body { padding: 0; }
            .receipt-wrapper { border: none; padding: 0; }
            .no-print-bar { display: none !important; }
        }
    </style>
    <script src="https://kit.fontawesome.com/your-font-awesome-kit.js" crossorigin="anonymous"></script>
</head>
<body>

    <!-- INTERACTIVE CONTROL PANEL BAR -->
    <div class="no-print-bar">
        <span style="font-weight: 600; color: #475569;">📄 Transaction Voucher Preview Panel</span>
        <div>
            <button onclick="window.print();" class="print-btn"><i class="fa-solid fa-print"></i> Execute Print / Save PDF</button>
        </div>
    </div>

    <!-- MAIN RECEIPT BODY CANVASS -->
    <div class="receipt-wrapper">
        
        <div class="header-layout">
            <div>
                <h1 class="institution-title">Quickspace Hub</h1>
                <p style="color: #64748b; margin: 4px 0 0 0; font-size: 13px;">Official Academic Financial Services Division</p>
            </div>
            <div style="text-align: right;">
                <span class="receipt-badge">Payment Receipt</span>
                <p style="margin: 8px 0 0 0; font-size: 12px; color: #64748b; font-family: monospace;">ID: TXN-{{ str_pad($transaction->id, 6, '0', STR_PAD_LEFT) }}</p>
            </div>
        </div>

        <div class="meta-grid">
            <div>
                <div class="section-title">Issued To Student Instance</div>
                <div style="font-size: 16px; font-weight: 700; color: #0f172a;">{{ $transaction->student->first_name }} {{ $transaction->student->last_name }}</div>
                <div style="margin-top: 4px; color: #4f46e5; font-family: monospace; font-weight: 700;">System ID: {{ $transaction->student->student_id_number }}</div>
                @if($transaction->student->enrollments->first())
                    <div style="margin-top: 2px; color: #475569;">Program: {{ $transaction->student->enrollments->first()->program->name }}</div>
                @endif
            </div>
            <div style="text-align: right;">
                <div class="section-title">Payment Information Mapping</div>
                <div style="font-weight: 600;">Date: {{ \Carbon\Carbon::parse($transaction->transaction_date)->format('F d, Y') }}</div>
                <div style="color: #475569; margin-top: 4px;">Method: {{ $transaction->payment_method ?? 'N/A' }}</div>
                @if($transaction->reference_no)
                    <div style="color: #64748b; font-size: 12px; font-family: monospace; margin-top: 2px;">Ref No: {{ $transaction->reference_no }}</div>
                @endif
            </div>
        </div>

        <table class="item-table">
            <thead>
                <tr>
                    <th>Academic Term Context</th>
                    <th>Fee Allocation Category</th>
                    <th>Allocation Type Mapping</th>
                    <th style="text-align: right;">Amount Processed</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td style="font-weight: 600; color: #0f172a;">{{ $transaction->period->name }}</td>
                    <td style="text-transform: capitalize;">{{ $transaction->fee_category }} Allocation</td>
                    <td>
                        <span style="font-weight: 700; color: #10b981; font-size: 12px; text-transform: uppercase;">Credit Payment</span>
                    </td>
                    <td style="text-align: right; font-weight: 700; font-size: 15px; color: #0f172a;">
                        ${{ number_format($transaction->amount, 2) }}
                    </td>
                </tr>
            </tbody>
        </table>

        <div class="totals-block">
            <div class="total-row" style="border-top: 2px solid #0f172a; padding-top: 12px; font-size: 16px; font-weight: 800; color: #0f172a;">
                <span>Total Received Amount:</span>
                <span>${{ number_format($transaction->amount, 2) }}</span>
            </div>
        </div>

        @if($transaction->notes)
            <div style="background: #f8fafc; border: 1px solid #e2e8f0; padding: 12px 16px; border-radius: 6px; font-size: 12px; color: #64748b; margin-bottom: 40px;">
                <strong>Internal Memorandum Notes:</strong> {{ $transaction->notes }}
            </div>
        @endif

        <div class="footer-signature-block">
            <div>
                <p style="font-size: 12px; color: #94a3b8; margin: 0;">This document is an electronically confirmed record generated inside the registry infrastructure.</p>
            </div>
            <div style="text-align: center; width: 200px;">
                <div style="border-bottom: 1px solid #64748b; height: 40px;"></div>
                <p style="font-size: 11px; font-weight: 700; color: #64748b; text-transform: uppercase; margin-top: 8px; letter-spacing: 0.5px;">Authorized Signature</p>
            </div>
        </div>

    </div>

</body>
</html>