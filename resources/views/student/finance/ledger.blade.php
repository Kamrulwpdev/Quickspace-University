@extends('layouts.admin')

@section('content')
<div style="padding: 24px; max-width: 1200px; margin: 0 auto; font-family: 'Inter', system-ui, -apple-system, sans-serif;">
    
    <!-- Header Block Component -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 28px;">
        <div>
            <h2 style="font-size: 24px; font-weight: 800; color: #1e293b; margin: 0; letter-spacing: -0.5px;">Tuition & Accounts Ledger</h2>
            <p style="color: #64748b; font-size: 14px; margin: 4px 0 0 0; font-weight: 500;">Review your live itemized invoices, active waivers, and dynamic payment records.</p>
        </div>
        
        <div style="display: flex; gap: 12px;">
            <!-- Print Action Configuration -->
            <button onclick="window.print()" style="background: #ffffff; color: #475569; border: 1px solid #e2e8f0; padding: 11px 20px; border-radius: 10px; font-size: 14px; font-weight: 600; cursor: pointer; display: flex; align-items: center; gap: 8px; transition: all 0.2s;" onmouseover="this.style.background='#f8fafc'" onmouseout="this.style.background='#ffffff'">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 16px; height: 16px;">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0 1 10.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0 .229 2.523a1.125 1.125 0 0 1-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0 0 21 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 0 0-1.913-.247M6.34 18H5.25A2.25 2.25 0 0 1 3 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 0 1 1.913-.247m10.5 0a48.536 48.536 0 0 0-10.5 0m10.5 0V3.375c0-.621-.504-1.125-1.125-1.125h-8.25c-.621 0-1.125.504-1.125 1.125v3.659M18 10.5h.008v.008H18V10.5Zm-3 0h.008v.008H15V10.5Z" />
                </svg>
                Print Statement
            </button>

            @if($outstandingBalance > 0)
                <button onclick="openPaymentModal()" style="background: #4f46e5; color: #ffffff; border: none; padding: 11px 22px; border-radius: 10px; font-size: 14px; font-weight: 700; cursor: pointer; display: flex; align-items: center; gap: 8px; box-shadow: 0 4px 12px rgba(79, 70, 229, 0.25); transition: all 0.2s;" onmouseover="this.style.background='#4338ca'" onmouseout="this.style.background='#4f46e5'">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 16px; height: 16px;">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 0 0 2.25-2.25V6.75A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25v10.5A2.25 2.25 0 0 0 4.5 19.5Z" />
                    </svg>
                    Pay Outstanding Dues
                </button>
            @endif
        </div>
    </div>

    <!-- Alert / Response Banners -->
    @if(session('success'))
        <div style="background: #ecfdf5; border: 1px solid #a7f3d0; color: #065f46; padding: 14px 20px; border-radius: 12px; font-size: 14px; font-weight: 600; margin-bottom: 24px;">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div style="background: #fef2f2; border: 1px solid #fca5a5; color: #991b1b; padding: 14px 20px; border-radius: 12px; font-size: 14px; font-weight: 600; margin-bottom: 24px;">
            {{ session('error') }}
        </div>
    @endif

    <!-- Financial Core Status Widgets -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 20px; margin-bottom: 36px;">
        
        <!-- Net Account Standing Badge -->
        <div style="background: #ffffff; padding: 24px; border: 1px solid #e2e8f0; border-radius: 16px; box-shadow: 0 1px 3px rgba(0,0,0,0.02); display: flex; align-items: center; justify-content: space-between;">
            <div>
                <span style="font-size: 12px; font-weight: 700; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px;">Financial Status</span>
                <div style="font-size: 24px; font-weight: 800; margin-top: 6px; color: {{ $outstandingBalance <= 0 ? '#10b981' : '#ef4444' }};">
                    {{ $financialStatus }}
                </div>
            </div>
            <div style="width: 48px; height: 48px; border-radius: 12px; display: flex; align-items: center; justify-content: center; background: {{ $outstandingBalance <= 0 ? '#ecfdf5' : '#fef2f2' }}; color: {{ $outstandingBalance <= 0 ? '#10b981' : '#ef4444' }};">
                @if($outstandingBalance <= 0)
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" style="width: 22px; height: 22px;">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                @else
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" style="width: 22px; height: 22px;">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
                    </svg>
                @endif
            </div>
        </div>

        <!-- Net Balance Assessment Card -->
        <div style="background: #ffffff; padding: 24px; border: 1px solid #e2e8f0; border-radius: 16px; box-shadow: 0 1px 3px rgba(0,0,0,0.02); display: flex; align-items: center; justify-content: space-between;">
            <div>
                <span style="font-size: 12px; font-weight: 700; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px;">Net Payable Dues</span>
                <div style="font-size: 24px; font-weight: 800; margin-top: 6px; color: #1e293b;">
                    BDT {{ number_format($outstandingBalance, 2) }}
                </div>
            </div>
            <div style="width: 48px; height: 48px; border-radius: 12px; display: flex; align-items: center; justify-content: center; background: #f8fafc; color: #475569;">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 22px; height: 22px;">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818.879.879a3 3 0 0 0 4.243 0 3 3 0 0 0 0-4.242 3 3 0 0 0-4.243 0 3 3 0 0 1 0-4.243 3 3 0 0 1 4.242 0m-2.336-1.79V3m0 18v-1.791" />
                </svg>
            </div>
        </div>

    </div>

    <!-- Semester-wise Partition Matrices -->
    @forelse($ledgerHistory as $semester => $transactions)
        @php
            $semesterDebit = collect($transactions)->where('transaction_type', 'debit')->sum('amount');
            $semesterCredit = collect($transactions)->where('transaction_type', 'credit')->sum('amount');
        @endphp

        <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 16px; overflow: hidden; margin-bottom: 28px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.01), 0 2px 4px -1px rgba(0,0,0,0.01);">
            
            <!-- Contextual Banner Bar -->
            <div style="background: #f8fafc; padding: 16px 24px; border-bottom: 1px solid #e2e8f0; display: flex; justify-content: space-between; align-items: center;">
                <span style="font-size: 15px; font-weight: 700; color: #1e293b; display: flex; align-items: center; gap: 8px;">
                    <span style="width: 6px; height: 6px; background: #4f46e5; border-radius: 50%;"></span>
                    {{ $semester }} Statement
                </span>
            </div>
            
            <!-- Table Interface View -->
            <div style="overflow-x: auto;">
                <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 13.5px; min-width: 700px;">
                    <thead>
                        <tr style="background: #ffffff; border-bottom: 1px solid #e2e8f0; color: #64748b; font-weight: 700;">
                            <th style="padding: 16px 24px;">Transaction Date</th>
                            <th style="padding: 16px 24px;">Reference No</th>
                            <th style="padding: 16px 24px;">Fee Category / Particulars</th>
                            <th style="padding: 16px 24px; text-align: right;">Charges (Debit)</th>
                            <th style="padding: 16px 24px; text-align: right;">Payments (Credit)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($transactions as $txn)
                            <tr style="border-bottom: 1px solid #f8fafc; color: #334155; transition: background 0.15s;" onmouseover="this.style.background='#fbfcfe'" onmouseout="this.style.background='transparent'">
                                
                                <!-- 1. Transaction Date -->
                                <td style="padding: 16px 24px; color: #64748b; font-weight: 500;">
                                    {{ date('M d, Y', strtotime($txn['transaction_date'])) }}
                                </td>
                                
                                <!-- 2. Reference Number Matrix -->
                                <td style="padding: 16px 24px; font-family: 'JetBrains Mono', monospace; font-size: 12.5px; color: #475569; font-weight: 600;">
                                    {{ $txn['reference_no'] ?? 'N/A' }}
                                    @if($txn['payment_method'])
                                        <span style="display: block; font-size: 10.5px; color: #94a3b8; font-family: sans-serif; font-weight: 500; margin-top: 2px;">
                                            via {{ $txn['payment_method'] }}
                                        </span>
                                    @endif
                                </td>
                                
                                <!-- 3. Fee Category / Particulars Description -->
                                <td style="padding: 16px 24px; font-weight: 600; color: #1e293b;">
                                    {{ $txn['fee_category'] }}
                                </td>
                                
                                <!-- 4. Charge Amount Breakdown (Debit) -->
                                <td style="padding: 16px 24px; text-align: right; color: #dc2626; font-weight: 600;">
                                    {{ $txn['transaction_type'] === 'debit' ? 'BDT '.number_format($txn['amount'], 2) : '—' }}
                                </td>
                                
                                <!-- 5. Paid Amount Breakdown (Credit) -->
                                <td style="padding: 16px 24px; text-align: right; color: #16a34a; font-weight: 700;">
                                    {{ $txn['transaction_type'] === 'credit' ? 'BDT '.number_format($txn['amount'], 2) : '—' }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    
                    <!-- Semester Dynamic Aggregation Footer -->
                    <tfoot>
                        <tr style="background: #f8fafc; border-top: 2px solid #e2e8f0; font-weight: 800; color: #1e293b;">
                            <td colspan="3" style="padding: 16px 24px; text-align: right;">Semester Summary:</td>
                            <td style="padding: 16px 24px; text-align: right; color: #dc2626;">BDT {{ number_format($semesterDebit, 2) }}</td>
                            <td style="padding: 16px 24px; text-align: right; color: #16a34a;">BDT {{ number_format($semesterCredit, 2) }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    @empty
        <!-- Empty Ledger Fallback State Template Matrix -->
        <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 16px; padding: 48px 24px; text-align: center; color: #94a3b8;">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width: 42px; height: 42px; margin: 0 auto 12px auto; display: block; opacity: 0.6;">
                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0 1 15.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.008M3.75 6.75v.008M3.75 9v.008M3.75 11.25v.008M3.75 13.5v.008M3.75 15.75v.008M3.75 18v.008M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
            </svg>
            <span style="font-size: 14px; font-weight: 500;">No formal transaction statement structures were recorded for this profile context.</span>
        </div>
    @endforelse

    <!-- Interactive Checkout Gateway Selector Modal -->
    <div id="paymentModal" style="display: none; position: fixed; inset: 0; background: rgba(15, 23, 42, 0.6); backdrop-filter: blur(4px); z-index: 9999; align-items: center; justify-content: center; padding: 16px;">
        <div style="background: #ffffff; max-width: 480px; width: 100%; border-radius: 16px; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25); border: 1px solid #e2e8f0; overflow: hidden; animation: modalFadeIn 0.2s ease-out;">
            
            <!-- Modal Header -->
            <div style="padding: 20px 24px; border-bottom: 1px solid #e2e8f0; display: flex; justify-content: space-between; align-items: center; background: #f8fafc;">
                <div>
                    <h3 style="margin: 0; font-size: 16px; font-weight: 800; color: #1e293b;">Select Payment Gateway</h3>
                    <p style="margin: 4px 0 0 0; font-size: 12px; color: #64748b; font-weight: 500;">Payable Amount: <strong>BDT {{ number_format($outstandingBalance, 2) }}</strong></p>
                </div>
                <button onclick="closePaymentModal()" style="background: transparent; border: none; color: #94a3b8; cursor: pointer; font-size: 20px; padding: 4px; line-height: 1;">&times;</button>
            </div>

            <!-- Modal Body / Payment Options -->
            <div style="padding: 24px; display: flex; flex-direction: column; gap: 12px;">
                
                <!-- bKash Option Form -->
                <form id="bkashPaymentForm" action="{{ route('student.payment.initiate') }}" method="POST" style="margin: 0;">
                    @csrf
                    <input type="hidden" name="gateway" value="bkash">
                    <input type="hidden" name="amount" value="{{ $outstandingBalance }}">
                    
                    <div onclick="document.getElementById('bkashPaymentForm').submit();" style="border: 1px solid #e2e8f0; border-radius: 12px; padding: 16px; display: flex; align-items: center; justify-content: space-between; cursor: pointer; transition: all 0.2s;" onmouseover="this.style.borderColor='#4f46e5'; this.style.background='#f8fafc';" onmouseout="this.style.borderColor='#e2e8f0'; this.style.background='transparent';">
                        <div style="display: flex; align-items: center; gap: 14px;">
                            <div style="width: 40px; height: 40px; background: #e30773; border-radius: 8px; display: flex; align-items: center; justify-content: center; color: #fff; font-weight: 800; font-size: 12px;">bKash</div>
                            <div>
                                <span style="display: block; font-size: 14px; font-weight: 700; color: #1e293b;">bKash Wallet</span>
                                <span style="font-size: 11px; color: #64748b; font-weight: 500;">Instant personal/merchant payment checkout</span>
                            </div>
                        </div>
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="#94a3b8" style="width: 14px; height: 14px;">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                        </svg>
                    </div>
                </form>

                <!-- SSLCommerz Option Form -->
                <form id="sslPaymentForm" action="{{ route('student.payment.initiate') }}" method="POST" style="margin: 0;">
                    @csrf
                    <input type="hidden" name="gateway" value="sslcommerz">
                    <input type="hidden" name="amount" value="{{ $outstandingBalance }}">
                    
                    <div onclick="document.getElementById('sslPaymentForm').submit();" style="border: 1px solid #e2e8f0; border-radius: 12px; padding: 16px; display: flex; align-items: center; justify-content: space-between; cursor: pointer; transition: all 0.2s;" onmouseover="this.style.borderColor='#4f46e5'; this.style.background='#f8fafc';" onmouseout="this.style.borderColor='#e2e8f0'; this.style.background='transparent';">
                        <div style="display: flex; align-items: center; gap: 14px;">
                            <div style="width: 40px; height: 40px; background: #002e5b; border-radius: 8px; display: flex; align-items: center; justify-content: center; color: #fff; font-weight: 800; font-size: 11px;">SSL</div>
                            <div>
                                <span style="display: block; font-size: 14px; font-weight: 700; color: #1e293b;">SSLCommerz Hub</span>
                                <span style="font-size: 11px; color: #64748b; font-weight: 500;">Pay via Cards, Internet Banking, or MFS</span>
                            </div>
                        </div>
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="#94a3b8" style="width: 14px; height: 14px;">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                        </svg>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>

<style>
    @keyframes modalFadeIn {
        from { opacity: 0; transform: scale(0.95); }
        to { opacity: 1; transform: scale(1); }
    }
    @media print {
        button, #paymentModal, header, nav, .sidebar {
            display: none !important;
        }
        body, div {
            padding: 0 !important;
            background: #ffffff !important;
        }
    }
</style>

<script>
    function openPaymentModal() {
        const modal = document.getElementById('paymentModal');
        modal.style.display = 'flex';
    }

    function closePaymentModal() {
        const modal = document.getElementById('paymentModal');
        modal.style.display = 'none';
    }

    window.onclick = function(event) {
        const modal = document.getElementById('paymentModal');
        if (event.target === modal) {
            closePaymentModal();
        }
    }
</script>
@endsection