@extends('layouts.admin')

@section('title', 'Tuition & Fees Ledger')

@push('styles')
<style>
    .action-row-header { 
        display: flex; 
        justify-content: space-between; 
        align-items: center; 
        margin-bottom: 24px; 
        flex-wrap: wrap; 
        gap: 16px; 
    }
    .header-actions-group { 
        display: flex; 
        align-items: center; 
        gap: 8px; 
        flex-wrap: wrap; 
        flex-shrink: 0; 
    }
    
    .action-btn { background: #10b981; color: white; border: none; padding: 10px 20px; border-radius: 8px; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; gap: 8px; text-decoration: none; font-size: 13px; }
    .action-btn:hover { background: #059669; }
    
    /* Export Button Styles */
    .export-btn { background: #ffffff; border: 1px solid #cbd5e1; color: #475569; padding: 10px 16px; border-radius: 8px; font-weight: 600; cursor: pointer; display: inline-flex; align-items: center; gap: 6px; text-decoration: none; font-size: 13px; transition: all 0.2s; }
    .export-btn:hover { background: #f8fafc; border-color: #94a3b8; color: #1e293b; }
    
    /* Premium KPI Summary Dashboard Cards */
    .kpi-container { display: grid; grid-template-columns: repeat(1, minmax(0, 1fr)); gap: 24px; margin-bottom: 24px; }
    @media (min-width: 768px) { .kpi-container { grid-template-columns: repeat(3, minmax(0, 1fr)); } }
    .kpi-card { background: #ffffff; border: 1px solid #e2e8f0; border-radius: 16px; padding: 20px 24px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 1px 3px rgba(0,0,0,0.02); }
    .kpi-title { font-size: 11px; font-weight: 700; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px; margin: 0; }
    .kpi-value { font-size: 22px; font-weight: 800; color: #1e293b; margin: 4px 0 0 0; }
    .kpi-icon-box { width: 44px; height: 44px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 18px; }
    
    /* Filtering Bar CSS */
    .filter-bar-container { background: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 16px; margin-bottom: 20px; display: flex; flex-wrap: wrap; gap: 12px; align-items: center; }

    .table-container-card { overflow: hidden; border: 1px solid #e2e8f0; box-shadow: 0 1px 3px rgba(0,0,0,0.05); background: #ffffff; border-radius: 16px; width: 100%; }
    table { width: 100%; border-collapse: collapse; text-align: left; }
    th { padding: 16px 24px; font-size: 11px; color: #64748b; font-weight: 700; text-transform: uppercase; background: #fafafa; border-bottom: 1px solid #e2e8f0; }
    td { padding: 16px 24px; font-size: 14px; border-bottom: 1px solid #e2e8f0; color: #334155; vertical-align: middle; }
    
    .txn-type { display: inline-flex; align-items: center; font-size: 11px; font-weight: 700; padding: 2px 8px; border-radius: 20px; text-transform: uppercase; }
    .txn-type.debit { background: #fef2f2; color: #ef4444; }
    .txn-type.credit { background: #ecfdf5; color: #10b981; }

    /* Modal Layout Engine */
    .modal-overlay { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(15, 23, 42, 0.6); backdrop-filter: blur(4px); z-index: 999; justify-content: center; align-items: center; }
    .modal-card { background: white; border-radius: 16px; width: 100%; max-width: 550px; box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1); border: 1px solid #e2e8f0; overflow: hidden; animation: modalPop 0.25s ease-out; }
    .modal-header { padding: 20px 24px; border-bottom: 1px solid #f1f5f9; display: flex; justify-content: space-between; align-items: center; }
    .modal-body { padding: 24px; }
    .modal-footer { padding: 16px 24px; background: #f8fafc; border-top: 1px solid #f1f5f9; display: flex; justify-content: flex-end; gap: 8px; }
    
    .form-group { display: flex; flex-direction: column; gap: 6px; margin-bottom: 16px; }
    .form-group label { font-size: 11px; font-weight: 700; color: #64748b; text-transform: uppercase; }
    .form-input { padding: 10px 14px; border-radius: 8px; border: 1px solid #cbd5e1; font-size: 14px; outline: none; background: white; color: #334155; }
    .form-input:focus { border-color: #10b981; }
    .btn-neutral { background: white; border: 1px solid #cbd5e1; color: #475569; padding: 8px 16px; border-radius: 6px; cursor: pointer; font-weight: 600; font-size: 13px; }

    @keyframes modalPop {
        from { transform: scale(0.95); opacity: 0; }
        to { transform: scale(1); opacity: 1; }
    }

    /* Print Stylesheet overrides */
    @media print {
        body * { visibility: hidden; }
        #printableLedgerArea, #printableLedgerArea * { visibility: visible; }
        #printableLedgerArea { position: absolute; left: 0; top: 0; width: 100%; }
        .action-row-header, .filter-bar-container, .export-btn, .action-btn, th:last-child, td:last-child { display: none !important; }
        .table-container-card { border: none; box-shadow: none; }
        th { background: #f1f5f9 !important; color: #000 !important; }
    }
</style>
@endpush

@section('content')
    <div class="action-row-header">
        <div>
            <h2 style="font-size: 24px; font-weight: 800; color: #1e293b; letter-spacing: -0.5px;">Tuition & Fees Ledger</h2>
            <p style="color: #64748b; font-size: 14px; margin: 4px 0 0 0;">Review campus billing histories, tuition invoices, and transactional payments</p>
        </div>
        
        <div class="header-actions-group">
            <!-- Export Options Button Group -->
            <button onclick="exportFilteredCSV()" class="export-btn" title="Export current view to CSV">
                <i class="fa-solid fa-file-csv" style="color: #059669; font-size: 14px;"></i> Export CSV
            </button>
            <button onclick="printLedgerSummary()" class="export-btn" title="Print structured PDF Summary">
                <i class="fa-solid fa-print" style="color: #4f46e5; font-size: 14px;"></i> Print Ledger
            </button>
            
            <!-- Ledger Entry Trigger -->
            <button onclick="openTxnModal()" class="action-btn">
                <i class="fa-solid fa-file-invoice-dollar"></i> Create Ledger Entry
            </button>
        </div>
    </div>

    @if(session('success'))
        <div style="background: #ecfdf5; border: 1px solid #10b981; color: #065f46; padding: 14px; border-radius: 8px; font-size: 14px; font-weight: 600; margin-bottom: 24px;">
            <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
        </div>
    @endif

    <!-- FINANCIAL ANALYTICS KPIs BAR -->
    <div class="kpi-container">
        <!-- Card 1: Total Assessments Billed -->
        <div class="kpi-card">
            <div>
                <p class="kpi-title">Total Assessments (Debits)</p>
                <h3 class="kpi-value">${{ number_format($totalDebits ?? 0, 2) }}</h3>
            </div>
            <div class="kpi-icon-box" style="background: #eff6ff; color: #3b82f6;">
                <i class="fa-solid fa-file-invoice"></i>
            </div>
        </div>

        <!-- Card 2: Revenue Collections -->
        <div class="kpi-card">
            <div>
                <p class="kpi-title">Total Collected (Credits)</p>
                <h3 class="kpi-value" style="color: #10b981;">${{ number_format($totalCredits ?? 0, 2) }}</h3>
            </div>
            <div class="kpi-icon-box" style="background: #ecfdf5; color: #10b981;">
                <i class="fa-solid fa-vault"></i>
            </div>
        </div>

        <!-- Card 3: Outstanding Receivables Balance -->
        <div class="kpi-card">
            <div>
                <p class="kpi-title">Net Outstanding Dues</p>
                <h3 class="kpi-value" style="color: {{ ($netBalance ?? 0) > 0 ? '#d97706' : '#1e293b' }};">
                    ${{ number_format($netBalance ?? 0, 2) }}
                </h3>
            </div>
            <div class="kpi-icon-box" style="background: #fffbeb; color: #d97706;">
                <i class="fa-solid fa-scale-balanced"></i>
            </div>
        </div>
    </div>

    <!-- INTERACTIVE FILTER BAR -->
    <div class="filter-bar-container">
        <!-- 1. Search Bar -->
        <div style="flex: 2; min-width: 200px; display: flex; flex-direction: column; gap: 4px;">
            <label style="font-size: 10px; font-weight: 700; color: #64748b; text-transform: uppercase;">Search Student</label>
            <div style="position: relative; display: flex; align-items: center;">
                <i class="fa-solid fa-magnifying-glass" style="position: absolute; left: 12px; color: #94a3b8; font-size: 13px;"></i>
                <input type="text" id="filterSearch" onkeyup="filterLedgerTable()" placeholder="Name or Student ID..." style="padding: 8px 12px 8px 34px; width: 100%; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 13px; outline: none; color: #334155;">
            </div>
        </div>

        <!-- 2. Term Scope Dropdown -->
        <div style="flex: 1; min-width: 150px; display: flex; flex-direction: column; gap: 4px;">
            <label style="font-size: 10px; font-weight: 700; color: #64748b; text-transform: uppercase;">Term Scope</label>
            <select id="filterTerm" onchange="filterLedgerTable()" style="padding: 8px 12px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 13px; outline: none; background: white; color: #334155;">
                <option value="">All Terms</option>
                @foreach($periods as $period)
                    <option value="{{ $period->name }}">{{ $period->name }}</option>
                @endforeach
            </select>
        </div>

        <!-- 3. Category Dropdown -->
        <div style="flex: 1; min-width: 150px; display: flex; flex-direction: column; gap: 4px;">
            <label style="font-size: 10px; font-weight: 700; color: #64748b; text-transform: uppercase;">Category</label>
            <select id="filterCategory" onchange="filterLedgerTable()" style="padding: 8px 12px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 13px; outline: none; background: white; color: #334155;">
                <option value="">All Categories</option>
                <option value="tuition">Tuition Fees</option>
                <option value="admission">Admission Registration</option>
                <option value="library">Library Services</option>
                <option value="lab">Lab Infrastructure</option>
                <option value="other">Miscellaneous Fee</option>
            </select>
        </div>

        <!-- 4. Reset Button -->
        <div style="align-self: flex-end;">
            <button type="button" onclick="resetLedgerFilters()" style="background: #f1f5f9; border: 1px solid #cbd5e1; color: #475569; padding: 8px 16px; border-radius: 6px; font-size: 13px; font-weight: 600; cursor: pointer; display: inline-flex; align-items: center; gap: 6px;">
                <i class="fa-solid fa-arrow-rotate-left"></i> Reset
            </button>
        </div>
    </div>

    <!-- Wrapped inside printable container for targeted window print queries -->
    <div id="printableLedgerArea" class="table-container-card">
        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Student ID / Name</th>
                    <th>Term Scope</th>
                    <th>Category</th>
                    <th>Allocation Type</th>
                    <th style="text-align: right;">Amount</th>
                    <th style="text-align: right;" class="actions-column">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transactions as $txn)
                    <tr class="ledger-row" 
                        data-student-name="{{ strtolower($txn->student->first_name . ' ' . $txn->student->last_name) }}" 
                        data-student-id="{{ strtolower($txn->student->student_id_number) }}" 
                        data-term="{{ $txn->period->name }}" 
                        data-category="{{ strtolower($txn->fee_category) }}"
                        data-raw-date="{{ \Carbon\Carbon::parse($txn->transaction_date)->format('Y-m-d') }}"
                        data-raw-type="{{ $txn->transaction_type == 'debit' ? 'Charge' : 'Payment' }}"
                        data-raw-amount="{{ $txn->transaction_type == 'debit' ? '-' : '' }}{{ $txn->amount }}">
                        
                        <td style="color: #64748b; font-weight: 500;">
                            {{ \Carbon\Carbon::parse($txn->transaction_date)->format('M d, Y') }}
                        </td>
                        <td>
                            <div style="font-weight: 600; color: #1e293b;">{{ $txn->student->first_name }} {{ $txn->student->last_name }}</div>
                            <div style="font-size: 11px; font-family: monospace; color: #4f46e5; margin-top: 1px;">{{ $txn->student->student_id_number }}</div>
                        </td>
                        <td style="font-weight: 500; color: #475569;">
                            {{ $txn->period->name }}
                        </td>
                        <td>
                            <div style="font-weight: 600; text-transform: capitalize; color: #334155;">{{ $txn->fee_category }}</div>
                            @if($txn->reference_no)
                                <div style="font-size: 11px; color: #94a3b8; margin-top: 1px;">Ref: {{ $txn->reference_no }}</div>
                            @endif
                        </td>
                        <td>
                            <span class="txn-type {{ $txn->transaction_type }}">
                                {{ $txn->transaction_type == 'debit' ? 'Charge' : 'Payment' }}
                            </span>
                        </td>
                        <td style="text-align: right; font-weight: 700; font-size: 15px; color: {{ $txn->transaction_type == 'debit' ? '#ef4444' : '#10b981' }};">
                            {{ $txn->transaction_type == 'debit' ? '-' : '+' }}${{ number_format($txn->amount, 2) }}
                        </td>

                        <td style="text-align: right;" class="actions-column">
                            @if($txn->transaction_type === 'credit')
                                <a href="{{ route('admin.students.transactions.receipt', $txn->id) }}" target="_blank" style="background: white; border: 1px solid #cbd5e1; color: #4f46e5; padding: 5px 10px; border-radius: 6px; text-decoration: none; font-size: 12px; font-weight: 600; display: inline-flex; align-items: center; gap: 4px;">
                                    <i class="fa-solid fa-print"></i> Receipt
                                </a>
                            @elseif(isset($txn->is_settled) && $txn->is_settled)
                                <span style="background: #e6fbf3; border: 1px solid #a7f3d0; color: #059669; padding: 5px 12px; border-radius: 6px; font-size: 11px; font-weight: 800; text-transform: uppercase; display: inline-flex; align-items: center; gap: 4px;">
                                    <i class="fa-solid fa-circle-check"></i> Paid
                                </span>
                            @else
                                <button type="button" 
                                        onclick="quickSettlement({{ $txn->student_id }}, {{ $txn->academic_period_id }}, '{{ $txn->fee_category }}', {{ $txn->amount }})" 
                                        style="background: #ecfdf5; border: 1px solid #10b981; color: #059669; padding: 5px 10px; border-radius: 6px; font-size: 12px; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; gap: 4px;">
                                    <i class="fa-solid fa-hand-holding-dollar"></i> Collect Payment
                                </button>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td id="noResultsLogged" colspan="7" style="text-align: center; padding: 32px; color: #94a3b8; font-size: 13px;">
                            <i class="fa-solid fa-receipt" style="font-size: 20px; display: block; margin-bottom: 8px;"></i>
                            No transactional statements logged on the ledger matrix.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- TRANSACTION LEDGER MODAL -->
    <div id="txnModal" class="modal-overlay">
        <div class="modal-card">
            <div class="modal-header">
                <h3 style="margin: 0; font-size: 16px; font-weight: 800;">Post Ledger Transaction</h3>
                <span onclick="closeTxnModal()" style="cursor: pointer; color: #94a3b8;"><i class="fa-solid fa-xmark"></i></span>
            </div>
            <form id="ledgerTxnForm" action="{{ route('admin.students.transactions.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label>Select Target Student Profile</label>
                        <select name="student_id" class="form-input" required>
                            <option value="" disabled selected>Identify student instance...</option>
                            @foreach($students as $student)
                                <option value="{{ $student->id }}">{{ $student->student_id_number }} — {{ $student->first_name }} {{ $student->last_name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div style="display: flex; gap: 12px;">
                        <div class="form-group" style="flex: 1;">
                            <label>Academic Period Context</label>
                            <select name="academic_period_id" class="form-input" required>
                                <option value="" disabled selected>Identify term...</option>
                                @foreach($periods as $period)
                                    <option value="{{ $period->id }}">{{ $period->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group" style="flex: 1;">
                            <label>Transaction Allocation Type</label>
                            <select name="transaction_type" id="txn_type" class="form-input" onchange="togglePaymentFields()" required>
                                <option value="debit">Charge Assessment (Invoice Fee)</option>
                                <option value="credit">Payment Collection (Receive Capital)</option>
                            </select>
                        </div>
                    </div>

                    <div style="display: flex; gap: 12px;">
                        <div class="form-group" style="flex: 1;">
                            <label>Fee Category Classification</label>
                            <select name="fee_category" class="form-input" required>
                                <option value="tuition">Tuition Fees</option>
                                <option value="admission">Admission Registration</option>
                                <option value="library">Library Services</option>
                                <option value="lab">Lab Infrastructure</option>
                                <option value="other">Miscellaneous Fee</option>
                            </select>
                        </div>
                        <div class="form-group" style="flex: 1;">
                            <label>Statement Value Amount ($)</label>
                            <input type="number" name="amount" step="0.01" min="0.01" class="form-input" placeholder="0.00" required>
                        </div>
                    </div>

                    <div style="display: flex; gap: 12px;">
                        <div class="form-group" style="flex: 1;">
                            <label>Transaction Logging Date</label>
                            <input type="date" name="transaction_date" class="form-input" value="{{ date('Y-m-d') }}" required>
                        </div>
                        <div class="form-group" style="flex: 1;">
                            <label>Reference # / Receipt No.</label>
                            <input type="text" name="reference_no" class="form-input" placeholder="e.g., BKASH-TXN7290">
                        </div>
                    </div>

                    <div class="form-group" id="payment_method_wrapper" style="display: none;">
                        <label>Collection Payment Method</label>
                        <select name="payment_method" id="payment_method" class="form-input">
                            <option value="" disabled selected>Select execution channel...</option>
                            <option value="bKash">bKash / Mobile Wallet</option>
                            <option value="Cash">Physical Counter Cash</option>
                            <option value="Card">Visa / Mastercard Processor</option>
                            <option value="Bank">Direct Wire / Institutional Vault</option>
                        </select>
                    </div>

                    <div class="form-group" style="margin-bottom: 0;">
                        <label>Internal Audit Notes</label>
                        <input type="text" name="notes" class="form-input" placeholder="Optional background context notes...">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" onclick="closeTxnModal()" class="btn-neutral">Cancel</button>
                    <button type="submit" class="action-btn">Commit Balance Changes</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openTxnModal(isQuickSettlement = false) { 
            if (!isQuickSettlement) {
                // If opening standard ledger entry modal, reset input options
                document.getElementById('ledgerTxnForm').reset();
                togglePaymentFields();
            }
            document.getElementById('txnModal').style.display = 'flex'; 
        }

        function closeTxnModal() { document.getElementById('txnModal').style.display = 'none'; }
        
        function togglePaymentFields() {
            const txnType = document.getElementById('txn_type').value;
            const pmWrapper = document.getElementById('payment_method_wrapper');
            const pmInput = document.getElementById('payment_method');
            
            if (txnType === 'credit') {
                pmWrapper.style.display = 'flex';
                pmInput.setAttribute('required', 'required');
            } else {
                pmWrapper.style.display = 'none';
                pmInput.removeAttribute('required');
                pmInput.value = '';
            }
        }

        // Quick Settlement Pre-fill Handler
        function quickSettlement(studentId, periodId, category, amount) {
            const form = document.getElementById('ledgerTxnForm');
            
            // Map the transaction variables
            form.querySelector('select[name="student_id"]').value = studentId;
            form.querySelector('select[name="academic_period_id"]').value = periodId;
            form.querySelector('select[name="fee_category"]').value = category;
            form.querySelector('input[name="amount"]').value = parseFloat(amount).toFixed(2);
            
            // Force payment/credit mode & trigger payment display dropdown fields
            document.getElementById('txn_type').value = 'credit';
            togglePaymentFields();

            // Set clean note context
            form.querySelector('input[name="notes"]').value = `Clearing balance for outstanding ${category} fee`;

            // Display Pre-filled modal
            openTxnModal(true);
        }

        // Live Javascript Filter Engine
        function filterLedgerTable() {
            const searchVal = document.getElementById('filterSearch').value.toLowerCase().trim();
            const termVal = document.getElementById('filterTerm').value;
            const categoryVal = document.getElementById('filterCategory').value.toLowerCase();

            const rows = document.querySelectorAll('.ledger-row');
            let visibleCount = 0;

            rows.forEach(row => {
                const studentName = row.getAttribute('data-student-name');
                const studentId = row.getAttribute('data-student-id');
                const rowTerm = row.getAttribute('data-term');
                const rowCategory = row.getAttribute('data-category');

                const matchesSearch = !searchVal || studentName.includes(searchVal) || studentId.includes(searchVal);
                const matchesTerm = !termVal || rowTerm === termVal;
                const matchesCategory = !categoryVal || rowCategory === categoryVal;

                if (matchesSearch && matchesTerm && matchesCategory) {
                    row.style.display = '';
                    visibleCount++;
                } else {
                    row.style.display = 'none';
                }
            });

            // Handle empty state row
            let emptyStateRow = document.getElementById('noResultsRow');
            const defaultEmptyRow = document.getElementById('noResultsLogged');

            // Hide/Show base empty state container if present
            if (defaultEmptyRow) {
                defaultEmptyRow.style.display = (visibleCount === 0 && rows.length === 0) ? '' : 'none';
            }

            if (visibleCount === 0 && rows.length > 0) {
                if (!emptyStateRow) {
                    const tbody = document.querySelector('table tbody');
                    emptyStateRow = document.createElement('tr');
                    emptyStateRow.id = 'noResultsRow';
                    emptyStateRow.innerHTML = `
                        <td colspan="7" style="text-align: center; padding: 32px; color: #94a3b8; font-size: 13px;">
                            <i class="fa-solid fa-magnifying-glass" style="font-size: 20px; display: block; margin-bottom: 8px;"></i>
                            No matches found for the active filter parameters.
                        </td>
                    `;
                    tbody.appendChild(emptyStateRow);
                }
            } else if (emptyStateRow) {
                emptyStateRow.remove();
            }
        }

        function resetLedgerFilters() {
            document.getElementById('filterSearch').value = '';
            document.getElementById('filterTerm').value = '';
            document.getElementById('filterCategory').value = '';
            filterLedgerTable();
        }

        /* Filtered Dataset CSV Export Engine */
        function exportFilteredCSV() {
            const rows = document.querySelectorAll('.ledger-row');
            const csvData = [];
            
            // Generate Headers
            csvData.push(['Date', 'Student ID', 'Student Name', 'Term Scope', 'Category', 'Allocation Type', 'Amount (USD)']);
            
            rows.forEach(row => {
                // Export matches active search metrics (non-hidden rows only)
                if (row.style.display !== 'none') {
                    const date = row.getAttribute('data-raw-date');
                    const studentId = row.getAttribute('data-student-id');
                    
                    // Reconstruct student name structure cleanly
                    const studentName = row.querySelector('td:nth-child(2) div:first-child').innerText.trim();
                    const term = row.getAttribute('data-term');
                    const category = row.getAttribute('data-category');
                    const type = row.getAttribute('data-raw-type');
                    const amount = row.getAttribute('data-raw-amount');
                    
                    csvData.push([
                        `"${date}"`,
                        `"${studentId.toUpperCase()}"`,
                        `"${studentName.replace(/"/g, '""')}"`,
                        `"${term}"`,
                        `"${category.toUpperCase()}"`,
                        `"${type}"`,
                        amount
                    ]);
                }
            });

            if (csvData.length <= 1) {
                alert("No filtered transaction details found to export.");
                return;
            }

            // Convert to CSV string format
            const csvContent = "data:text/csv;charset=utf-8," + csvData.map(e => e.join(",")).join("\n");
            const encodedUri = encodeURI(csvContent);
            const link = document.createElement("a");
            
            link.setAttribute("href", encodedUri);
            link.setAttribute("download", `ledger_export_${new Date().toISOString().slice(0,10)}.csv`);
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
        }

        /* Dynamic Printable Ledger Engine (For standard PDF generator outputs) */
        function printLedgerSummary() {
            // Check if there are matches in the current filter context
            const visibleRows = Array.from(document.querySelectorAll('.ledger-row')).filter(row => row.style.display !== 'none');
            
            if (visibleRows.length === 0) {
                alert("No filtered ledger items found to print.");
                return;
            }
            
            // Run native client browser printing pipeline
            window.print();
        }
    </script>
@endsection