<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Auth;
use App\Models\Payment; 
use App\Models\Invoice;
use App\Models\User;
use App\Notifications\InvoicePaidNotification;

class PaymentController extends Controller
{
    private $baseUrl;
    private $appKey;
    private $appSecret;
    private $username;
    private $password;

    public function __construct()
    {
        // Switch between sandbox testing environment and live environment automatically
        $this->baseUrl = env('BKASH_SANDBOX', true) 
            ? 'https://tokenized.sandbox.bka.sh/v1.2.0-beta' 
            : 'https://tokenized.pay.bka.sh/v1.2.0-beta';
            
        $this->appKey = env('BKASH_APP_KEY');
        $this->appSecret = env('BKASH_APP_SECRET');
        $this->username = env('BKASH_USERNAME');
        $this->password = env('BKASH_PASSWORD');
    }

    public function initiate(Request $request)
    {
        $request->validate([
            'gateway' => 'required|in:bkash,sslcommerz',
            'invoice_id' => 'required|exists:invoices,id' // Verify the source invoice exists
        ]);

        $gateway = $request->input('gateway');
        
        // Fetch the target invoice row verified against the authenticated user
        $invoice = Invoice::where('user_id', Auth::id())
            ->where('id', $request->input('invoice_id'))
            ->firstOrFail();

        if ($invoice->status === 'paid') {
            return back()->with('error', 'This invoice has already been settled.');
        }

        // Use the authentic invoice code as our merchant tracking transaction number reference
        $tranId = $invoice->invoice_number; 
        $amount = $invoice->total_amount;

        if ($gateway === 'bkash') {
            return $this->handleBkashSetup($amount, $tranId);
        }

        // SSLCommerz dynamic logic goes here...
        return "Redirecting to SSLCommerz tracking: " . $tranId;
    }

    /**
     * Phase 1 & 2: Token authentication & Payment generation inside bKash network
     */
    protected function handleBkashSetup($amount, $tranId)
    {
        // 1. Grant Token Request with explicit API headers
        $tokenResponse = Http::withHeaders([
            'username'     => $this->username,
            'password'     => $this->password,
            'Content-Type' => 'application/json',
            'Accept'       => 'application/json',
        ])->post("{$this->baseUrl}/tokenized/checkout/token/grant", [
            'app_key'    => $this->appKey,
            'app_secret' => $this->appSecret
        ]);

        if (!$tokenResponse->successful() || !isset($tokenResponse['id_token'])) {
            return back()->with('error', 'bKash Authentication Failed.');
        }

        $idToken = $tokenResponse['id_token'];

        // 2. Create Payment Request
        $paymentResponse = Http::withHeaders([
            'Authorization' => $idToken,
            'X-APP-Key'     => $this->appKey,
            'Content-Type'  => 'application/json',
            'Accept'        => 'application/json',
        ])->post("{$this->baseUrl}/tokenized/checkout/create", [
            'mode'                  => '0011', 
            'payerReference'        => auth()->user()->name ?? 'Student_Portal',
            'callbackURL'           => route('student.payment.callback'),
            'amount'                => $amount,
            'currency'              => 'BDT',
            'intent'                => 'sale',
            'merchantInvoiceNumber' => $tranId
        ]);

        if ($paymentResponse->successful() && isset($paymentResponse['bkashURL'])) {
            session(['bkash_payment_id' => $paymentResponse['paymentID']]);
            return redirect()->away($paymentResponse['bkashURL']);
        }

        return back()->with('error', 'Could not create bKash checkout instance: ' . ($paymentResponse['statusMessage'] ?? 'Unknown Error'));
    }

    /**
     * Phase 3: Execute Payment Verification Callback
     */
    public function callback(Request $request)
    {
        $status = $request->query('status');
        $paymentId = $request->query('paymentID');

        // Look up the corresponding invoice structure matching our ledger route configurations
        $invoiceNumber = $request->query('merchantInvoiceNumber');
        $invoice = Invoice::where('invoice_number', $invoiceNumber)->first();

        if ($status === 'success') {
            // 1. Call token/grant to obtain authorization header
            $tokenResponse = Http::withHeaders([
                'username'     => $this->username,
                'password'     => $this->password,
                'Content-Type' => 'application/json',
                'Accept'       => 'application/json',
            ])->post("{$this->baseUrl}/tokenized/checkout/token/grant", [
                'app_key'    => $this->appKey,
                'app_secret' => $this->appSecret
            ]);

            if ($tokenResponse->successful() && isset($tokenResponse['id_token'])) {
                $idToken = $tokenResponse['id_token'];

                // 2. Execute Payment Request to finalize transaction
                $executeResponse = Http::withHeaders([
                    'Authorization' => $idToken,
                    'X-APP-Key'     => $this->appKey,
                    'Content-Type'  => 'application/json',
                    'Accept'        => 'application/json',
                ])->post("{$this->baseUrl}/tokenized/checkout/execute", [
                    'paymentID' => $paymentId
                ]);

                if ($executeResponse->successful()) {
                    $resData = $executeResponse->json();
                    
                    // Verify if bKash transaction status confirms completion
                    if (($resData['transactionStatus'] ?? '') === 'Completed' || ($resData['transactionStatus'] ?? '') === 'Initiated') {
                        
                        // Map the success response variables to the ledger table schema
                        Payment::create([
                            'user_id'          => auth()->id(),
                            'gateway_name'     => 'bkash',
                            'payment_id'       => $resData['paymentID'] ?? $paymentId,
                            'trx_id'           => $resData['trxID'] ?? null,
                            'invoice_no'       => $resData['merchantInvoiceNumber'] ?? $invoiceNumber ?? 'TXN_UNK_' . time(),
                            'amount'           => $resData['amount'] ?? 0.00,
                            'currency'         => $resData['currency'] ?? 'BDT',
                            'status'           => 'completed',
                            'customer_wallet'  => $resData['customerMsisdn'] ?? null,
                            'raw_response'     => json_encode($resData) 
                        ]);

                     
                        // Update the internal system invoice tracking record to 'paid' status
                        if ($invoice && $invoice->status !== 'paid') {
                            $invoice->update(['status' => 'paid']);

                            // FETCH ADMINISTRATORS (Handles both lowercase and uppercase string variations)
                            $admins = User::whereIn('user_type', [
                                'admin', 
                                'super_admin', // Ensure the underscore matches your configuration exactly
                                'school_admin',
                            ])->get();
                            \Log::info('Admins found to notify: ' . $admins->count());
                            // Send database notification log
                            Notification::send($admins, new InvoicePaidNotification($invoice));
                        }

                        // Updated route mapping redirection to match 'student.ledger.index' exactly
                        return redirect()->route('student.ledger.index')
                                         ->with('success', 'Payment successful! Transaction ID: ' . ($resData['trxID'] ?? 'N/A'));
                    }
                }
            }
        }

        // 3. Log a record for auditing if the checkout failed or was explicitly canceled
        if ($paymentId) {
            Payment::create([
                'user_id'      => auth()->id(),
                'gateway_name' => 'bkash',
                'payment_id'   => $paymentId,
                'invoice_no'   => $invoiceNumber ?? 'FAILED_' . time(),
                'amount'       => 0.00,
                'status'       => 'failed',
                'raw_response' => json_encode($request->all()) 
            ]);
        }

        // Redirect safely back to the fixed ledger dashboard index reference route
        return redirect()->route('student.ledger.index')
                         ->with('error', 'Payment process cancelled or failed.');
    }

    /**
     * SIMULATE IMMEDIATE ACTION COMPILATION
     * Bypasses processing networks to flip system flags locally & alerts administrative tables
     */
    public function simulatePayment($id)
    {
        // 1. Fetch the targeted invoice
        $invoice = Invoice::findOrFail($id);

        if ($invoice->status === 'paid') {
            return back()->with('info', 'This statement invoice has already been cleared.');
        }

        // 2. Perform internal updates changing system state flags
        $invoice->update([
            'status' => 'paid',
            'updated_at' => now()
        ]);

        // 3. Create dummy transaction reference payload inside standard table structure
        Payment::create([
            'user_id'      => auth()->id(),
            'gateway_name' => 'simulated_mode',
            'payment_id'   => 'SIM-PAY-' . strtoupper(\Illuminate\Support\Str::random(10)),
            'trx_id'       => 'TRX-SIM-' . strtoupper(\Illuminate\Support\Str::random(8)),
            'invoice_no'   => $invoice->invoice_number ?? 'INV-SIM-' . time(),
            'amount'       => $invoice->total_amount ?? 18000.00,
            'currency'     => 'BDT',
            'status'       => 'completed',
            'raw_response' => json_encode(['simulation' => true, 'timestamp' => now()])
        ]);

        // 4. Gather operational admin structures matching configuration parameters
        $admins = User::whereIn('user_type', ['admin', 'super_admin', 'school_admin'])->get();

        // 5. Fire core Notification payload matrix standardizing lookups
        if ($admins->isNotEmpty()) {
            Notification::send($admins, new InvoicePaidNotification($invoice));
        }

        return redirect()->route('student.ledger.index')
                         ->with('success', 'Simulated execution completed! Receipt issued and system desk notified.');
    }
}