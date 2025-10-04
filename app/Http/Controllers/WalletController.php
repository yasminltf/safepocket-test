<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Inertia\Inertia;
use App\Models\WalletTransaction;
use App\Models\Transaction;
use App\Models\TransactionReceipt;
use App\Models\TransactionInvoice;
use App\TransactionStatus;
use Illuminate\Support\Facades\DB;
use App\Models\WalletInvoice;
use App\Mail\WalletInvoiceMail;
use App\Mail\WithdrawalRequestMail;
use Illuminate\Support\Facades\Mail;
use App\Services\BrevoMailService;
use App\Services\EveryPayService;
use App\Models\EveryPayPayment;

class WalletController extends Controller
{
    /**
     * Index - This is the wallet index page.
     *
     * @return \Inertia\Response
     */
    public function index()
    {
        $user = Auth::user();

        // Get transaction invoices (pending invoices) first
        $pendingInvoices = \App\Models\TransactionInvoice::where('user_id', $user->id)
            ->where('status', 'pending')
            ->with(['transaction.product', 'transaction.seller'])
            ->orderBy('created_at', 'desc')
            ->get();

        // Get pending transactions (deals waiting for payment from this user)
        // But exclude those that already have pending invoices
        $pendingDeals = Transaction::with(['buyer', 'seller.phoneVerification', 'product'])
            ->where('buyer_id', $user->id)
            ->where('status', TransactionStatus::ACCEPTED->value) // waiting for payment
            ->whereNotIn('id', $pendingInvoices->pluck('transaction_id')) // Exclude transactions that have pending invoices
            ->get()
            ->map(function($transaction) {
                return [
                    'id' => 'deal_' . $transaction->id,
                    'name' => $transaction->seller->name,
                    'phone' => $transaction->seller->phoneVerification?->phone_number ?? 'N/A',
                    'date' => $transaction->created_at->format('Y M d H:i'),
                    'created_at' => $transaction->created_at,
                    'amount' => number_format($transaction->product->price, 2),
                    'type' => 'deal_payment',
                    'status' => 'pending',
                    'product_name' => $transaction->product->title,
                    'transaction_ref' => $transaction->reference_code,
                    'description' => 'Payment for transaction #' . $transaction->reference_code . ' - ' . $transaction->product->title,
                    'has_receipt' => false,
                    'has_invoice' => false,
                    'category' => $transaction->product->category?->name ?? 'N/A',
                    'seller_name' => $transaction->seller->name,
                    'product_price' => number_format($transaction->product->price, 2)
                ];
            });

        // Get pending wallet transactions (pending withdrawals)
        $pendingWalletTransactions = WalletTransaction::where('user_id', $user->id)
            ->where('status', 'pending')
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function($walletTx) {
                return [
                    'id' => 'wallet_' . $walletTx->id,
                    'name' => $this->getWalletTransactionName($walletTx),
                    'phone' => '',
                    'date' => $walletTx->created_at->format('Y M d H:i'),
                    'created_at' => $walletTx->created_at,
                    'amount' => number_format($walletTx->amount, 2), // Keep the sign for proper display
                    'type' => $walletTx->type,
                    'status' => 'pending',
                    'description' => $walletTx->description,
                    'has_receipt' => false,
                    'has_invoice' => false,
                    'transaction_ref' => $walletTx->relatedTransaction?->reference_code ?? null,
                    'product_name' => $walletTx->relatedTransaction?->product?->title ?? null,
                    'category' => $walletTx->relatedTransaction?->product?->category?->name ?? null,
                    'seller_name' => $walletTx->relatedTransaction?->seller?->name ?? null,
                    'buyer_name' => $walletTx->relatedTransaction?->buyer?->name ?? null,
                    'bank_details' => isset($walletTx->metadata['bank_name']) ? $walletTx->metadata['bank_name'] : null,
                    'iban_last4' => isset($walletTx->metadata['iban']) ? substr($walletTx->metadata['iban'], -4) : null
                ];
            });

        // Get completed wallet transactions (deposits and withdrawals)
        $completedWalletTransactions = WalletTransaction::where('user_id', $user->id)
            ->where('status', 'completed')
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function($walletTx) {
                // Check if this wallet transaction has a receipt
                $receipt = \App\Models\TransactionReceipt::where('wallet_transaction_id', $walletTx->id)->first();

                return [
                    'id' => 'wallet_' . $walletTx->id,
                    'name' => $this->getWalletTransactionName($walletTx),
                    'phone' => '',
                    'date' => $walletTx->created_at->format('Y M d H:i'),
                    'created_at' => $walletTx->created_at,
                    'amount' => number_format($walletTx->amount, 2), // Keep the sign for proper display
                    'type' => $walletTx->type,
                    'status' => 'completed',
                    'description' => $walletTx->description,
                    'has_receipt' => $receipt ? true : false,
                    'receipt_number' => $receipt ? $receipt->receipt_number : null,
                    'has_invoice' => false,
                    'transaction_ref' => $walletTx->relatedTransaction?->reference_code ?? null,
                    'product_name' => $walletTx->relatedTransaction?->product?->title ?? null,
                    'category' => $walletTx->relatedTransaction?->product?->category?->name ?? null,
                    'seller_name' => $walletTx->relatedTransaction?->seller?->name ?? null,
                    'buyer_name' => $walletTx->relatedTransaction?->buyer?->name ?? null,
                    'bank_details' => isset($walletTx->metadata['bank_name']) ? $walletTx->metadata['bank_name'] : null,
                    'iban_last4' => isset($walletTx->metadata['iban']) ? substr($walletTx->metadata['iban'], -4) : null,
                    'payment_method' => isset($walletTx->metadata['payment_method']) ? $walletTx->metadata['payment_method'] : null
                ];
            });

        // Map pending invoices to the same format
        $pendingInvoicesMapped = $pendingInvoices->map(function($invoice) {
            return [
                'id' => 'invoice_' . $invoice->id,
                'name' => $invoice->transaction->seller->name,
                'phone' => $invoice->transaction->seller->phoneVerification?->phone_number ?? 'N/A',
                'date' => $invoice->created_at->format('Y M d H:i'),
                'created_at' => $invoice->created_at,
                'amount' => number_format($invoice->amount, 2),
                'type' => 'transaction_invoice',
                'status' => 'pending',
                'description' => 'Invoice for transaction #' . $invoice->transaction->reference_code . ' - ' . $invoice->transaction->product->title,
                'has_receipt' => false,
                'has_invoice' => true,
                'invoice_number' => $invoice->invoice_number,
                'product_name' => $invoice->transaction->product->title,
                'transaction_ref' => $invoice->transaction->reference_code,
                'category' => $invoice->transaction->product->category?->name ?? 'N/A',
                'seller_name' => $invoice->transaction->seller->name,
                'product_price' => number_format($invoice->transaction->product->price, 2),
                'expires_at' => $invoice->expires_at?->format('Y M d H:i') ?? null
            ];
        });

        // Combine and format all transactions
        $allTransactions = $pendingDeals->concat($pendingWalletTransactions)->concat($completedWalletTransactions)->concat($pendingInvoicesMapped)->sortByDesc('created_at')->values();

        return Inertia::render('Wallet/Index', [
            'balance' => $user->balance,
            'transactions' => $allTransactions,
            'canWithdraw' => $user->canWithdrawFunds()
        ]);
    }

    /**
     * Get the display name for wallet transactions
     */
    private function getWalletTransactionName($walletTx)
    {
        switch($walletTx->type) {
            case 'deposit':
                return 'Wallet Deposit';
            case 'withdraw':
                return 'Wallet Withdrawal';
            case 'transaction_payment':
                return $walletTx->relatedTransaction ?
                    'Payment to ' . $walletTx->relatedTransaction->seller->name :
                    'Transaction Payment';
            case 'payment_received':
                return $walletTx->relatedTransaction ?
                    'Payment from ' . $walletTx->relatedTransaction->buyer->name :
                    'Payment Received';
            case 'transaction_refund':
                return 'Transaction Refund';
            case 'withdrawal_refund':
                return 'Withdrawal Refund';
            default:
                return 'Wallet Transaction';
        }
    }

    /**
     * Deposit - This is the deposit page.
     *
     * @return \Inertia\Response
     */
    public function deposit()
    {
        return Inertia::render('Wallet/Deposit');
    }

    /**
     * Process deposit - Handle deposit payment processing
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function processDeposit(Request $request)
    {
        $validated = $request->validate([
            'amount' => 'required|numeric|min:1',
            'payment_method' => 'required|in:onlineBanking,card,invoice'
        ]);

        $user = Auth::user();
        $amount = (float) $validated['amount'];

        return DB::transaction(function () use ($user, $amount, $validated) {
            $balanceBefore = $user->balance;
            $balanceAfter = $balanceBefore + $amount;

            // Create wallet transaction record
            $walletTransaction = WalletTransaction::create([
                'user_id' => $user->id,
                'type' => 'deposit',
                'amount' => $amount,
                'balance_before' => $balanceBefore,
                'balance_after' => $balanceAfter,
                'status' => 'completed', // For now, mark as completed immediately
                'description' => 'Wallet deposit via ' . $validated['payment_method'],
                'metadata' => [
                    'payment_method' => $validated['payment_method'],
                    'processed_instantly' => true
                ],
                'processed_at' => now()
            ]);

            // Update user balance
            $user->balance = $balanceAfter;
            $user->save();

            return response()->json([
                'success' => true,
                'message' => 'Deposit successful!',
                'new_balance' => $user->balance,
                'transaction_id' => $walletTransaction->id
            ]);
        });
    }

    /**
     * Withdraw - This is the withdrawal page.
     *
     * @return \Inertia\Response
     */
    public function withdraw()
    {
        $user = Auth::user();

        // Check if user can withdraw based on verification level
        if (!$user->canWithdrawFunds()) {
            $requirements = $user->getWithdrawalRequirements();

            $errorMessage = 'Withdrawal requires advanced verification level. ';

            if (!empty($requirements['missing_requirements'])) {
                $missingItems = [];
                foreach ($requirements['missing_requirements'] as $requirement) {
                    switch ($requirement) {
                        case 'biometric':
                            $missingItems[] = 'biometric verification';
                            break;
                        case 'address':
                            $missingItems[] = 'address verification';
                            break;
                    }
                }

                if (count($missingItems) === 1) {
                    $errorMessage .= 'Please complete your ' . $missingItems[0] . ' to access withdrawals.';
                } else {
                    $errorMessage .= 'Please complete your ' . implode(' and ', $missingItems) . ' to access withdrawals.';
                }
            } else {
                $errorMessage .= 'Please upgrade your account to withdraw funds.';
            }

            return redirect()->route('wallet.index')->withErrors([
                'withdraw' => $errorMessage
            ]);
        }

        return Inertia::render('Wallet/Withdraw', [
            'balance' => $user->balance,
        ]);
    }

    /**
     * Pre Withdraw - This is the first step of the withdrawal process.
     *
     * @param Request $request
     * @return \Inertia\Response
     */
    public function preWithdraw(Request $request)
    {
        $user = Auth::user();

        // Check if user can withdraw based on verification level
        if (!$user->canWithdrawFunds()) {
            $requirements = $user->getWithdrawalRequirements();

            $errorMessage = 'Withdrawal requires advanced verification level. ';

            if (!empty($requirements['missing_requirements'])) {
                $missingItems = [];
                foreach ($requirements['missing_requirements'] as $requirement) {
                    switch ($requirement) {
                        case 'biometric':
                            $missingItems[] = 'biometric verification';
                            break;
                        case 'address':
                            $missingItems[] = 'address verification';
                            break;
                    }
                }

                if (count($missingItems) === 1) {
                    $errorMessage .= 'Please complete your ' . $missingItems[0] . ' to access withdrawals.';
                } else {
                    $errorMessage .= 'Please complete your ' . implode(' and ', $missingItems) . ' to access withdrawals.';
                }
            } else {
                $errorMessage .= 'Please upgrade your account to withdraw funds.';
            }

            return redirect()->route('wallet.index')->withErrors([
                'withdraw' => $errorMessage
            ]);
        }

        $withdrawData = $request->validate([
            'amount' => 'required|numeric|min:1',
            'bank_account_id' => 'required|integer|exists:bank_accounts,id',
            'bankName' => 'required|string',
            'iban' => 'required|string',
            'fullName' => 'required|string',
            'fee' => 'required|numeric',
            'amountToReceive' => 'required|numeric'
        ]);

        // Verify the bank account belongs to the authenticated user
        $bankAccount = \App\Models\BankAccount::where('id', $withdrawData['bank_account_id'])
                                              ->where('user_id', Auth::id())
                                              ->first();

        if (!$bankAccount) {
            return redirect()->back()->withErrors(['error' => 'Invalid bank account selected']);
        }

        return Inertia::render('Wallet/PreWithdraw', [
            'withdrawData' => $withdrawData,
            'pinEnabled' => $user->pin_enabled
        ]);
    }

    /**
     * Process withdrawal - Handle the actual withdrawal processing
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function processWithdrawal(Request $request)
    {
        $user = Auth::user();

        // Check if user can withdraw based on verification level
        if (!$user->canWithdrawFunds()) {
            $requirements = $user->getWithdrawalRequirements();

            $errorMessage = 'Withdrawal requires advanced verification level. ';

            if (!empty($requirements['missing_requirements'])) {
                $missingItems = [];
                foreach ($requirements['missing_requirements'] as $requirement) {
                    switch ($requirement) {
                        case 'biometric':
                            $missingItems[] = 'biometric verification';
                            break;
                        case 'address':
                            $missingItems[] = 'address verification';
                            break;
                    }
                }

                if (count($missingItems) === 1) {
                    $errorMessage .= 'Please complete your ' . $missingItems[0] . ' to access withdrawals.';
                } else {
                    $errorMessage .= 'Please complete your ' . implode(' and ', $missingItems) . ' to access withdrawals.';
                }
            } else {
                $errorMessage .= 'Please upgrade your account to withdraw funds.';
            }

            return response()->json([
                'success' => false,
                'message' => $errorMessage
            ], 403);
        }

        // Check if user has PIN enabled
        if (!$user->pin_enabled) {
            return response()->json([
                'success' => false,
                'message' => 'PIN code is required for withdrawals. Please set up your PIN code first.'
            ], 403);
        }

        $validated = $request->validate([
            'amount' => 'required|numeric|min:1',
            'bank_account_id' => 'required|integer|exists:bank_accounts,id',
            'bankName' => 'required|string',
            'iban' => 'required|string',
            'fullName' => 'required|string',
            'fee' => 'required|numeric',
            'amountToReceive' => 'required|numeric'
        ]);

        $totalAmount = (float) $validated['amount']; // Total amount including fees
        $netAmount = (float) $validated['amountToReceive']; // Amount user will receive
        $fee = (float) $validated['fee'];

        // Verify the bank account belongs to the authenticated user
        $bankAccount = \App\Models\BankAccount::where('id', $validated['bank_account_id'])
                                              ->where('user_id', Auth::id())
                                              ->first();

        if (!$bankAccount) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid bank account selected'
            ], 400);
        }

        // Check if user has sufficient balance
        if ($user->balance < $totalAmount) {
            return response()->json([
                'success' => false,
                'message' => 'Insufficient balance for withdrawal'
            ], 400);
        }

        return DB::transaction(function () use ($user, $totalAmount, $netAmount, $fee, $validated) {
            $balanceBefore = $user->balance;
            $balanceAfter = $balanceBefore - $totalAmount;

            // Create wallet transaction record
            $walletTransaction = WalletTransaction::create([
                'user_id' => $user->id,
                'type' => 'withdraw',
                'amount' => $totalAmount,
                'balance_before' => $balanceBefore,
                'balance_after' => $balanceAfter,
                'status' => 'pending', // Withdrawals start as pending
                'description' => 'Withdrawal to ' . $validated['bankName'] . ' (' . substr($validated['iban'], -4) . ')',
                'metadata' => [
                    'bank_account_id' => $validated['bank_account_id'],
                    'bank_name' => $validated['bankName'],
                    'iban' => $validated['iban'],
                    'full_name' => $validated['fullName'],
                    'gross_amount' => $totalAmount,
                    'net_amount' => $netAmount,
                    'fee' => $fee
                ]
            ]);

            // Update user balance immediately (deduct the amount)
            $user->balance = $balanceAfter;
            $user->save();

            // Send withdrawal request email notification
            try {
                Mail::to($user->email)->send(new WithdrawalRequestMail($walletTransaction));
            } catch (\Exception $e) {
                Log::error('Failed to send withdrawal request email', [
                    'user_id' => $user->id,
                    'withdrawal_id' => $walletTransaction->id,
                    'error' => $e->getMessage()
                ]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Withdrawal request submitted successfully!',
                'new_balance' => $user->balance,
                'transaction_id' => $walletTransaction->id
            ]);
        });
    }

    /**
     * Withdraw Success - This is the final step of the withdrawal process.
     *
     * @param Request $request
     * @return \Inertia\Response
     */
    public function withdrawSuccess(Request $request)
    {
        $withdrawData = $request->validate([
            'amount' => 'required|numeric|min:1',
            'bank_account_id' => 'required|integer|exists:bank_accounts,id',
            'bankName' => 'required|string',
            'iban' => 'required|string',
            'fullName' => 'required|string',
            'fee' => 'required|numeric',
            'amountToReceive' => 'required|numeric'
        ]);

        // Process the withdrawal and create transaction record
        $withdrawalResult = $this->processWithdrawal($request);
        $withdrawalData = $withdrawalResult->getData(true);

        if (!$withdrawalData['success']) {
            return redirect()->back()->withErrors(['error' => $withdrawalData['message']]);
        }

        return Inertia::render('Wallet/WithdrawSuccess', [
            'withdrawData' => $withdrawData,
            'transactionId' => $withdrawalData['transaction_id']
        ]);
    }

    /**
     * Create and send invoice for wallet deposit
     */
    public function createInvoice(Request $request)
    {
        try {
            $user = Auth::user();

            $validated = $request->validate([
                'amount' => 'required|numeric|min:1|max:10000',
                'payment_method' => 'required|string|in:invoice'
            ]);

            // Get financial settings for fee calculation
            $financialSettings = \App\Models\FinancialSettings::getActive();
            $fee = $financialSettings ? $financialSettings->invoice_fee_after : 0.00;
            $totalAmount = $validated['amount'] + $fee;

            // Create the invoice
            $invoice = WalletInvoice::create([
                'user_id' => $user->id,
                'amount' => $totalAmount, // Include fee in total amount
                'invoice_number' => WalletInvoice::generateInvoiceNumber(),
                'status' => 'pending',
                'payment_method' => $validated['payment_method'],
                'expires_at' => now()->addDays(30), // Invoice expires in 30 days
                'sent_at' => now(),
                'metadata' => [
                    'user_email' => $user->email,
                    'user_name' => $user->name(),
                    'created_via' => 'web_interface',
                    'base_amount' => $validated['amount'],
                    'fee' => $fee,
                    'total_amount' => $totalAmount
                ]
            ]);

            // Send email to user with PDF attachment
            try {
                Mail::to($user->email)->send(new WalletInvoiceMail($invoice));
                $emailSent = true;
            } catch (\Exception $e) {
                Log::error('Failed to send wallet invoice email', [
                    'user_id' => $user->id,
                    'invoice_number' => $invoice->invoice_number,
                    'error' => $e->getMessage()
                ]);
                $emailSent = false;
            }

            return response()->json([
                'success' => true,
                'message' => 'Invoice created and sent successfully',
                'invoice_number' => $invoice->invoice_number,
                'email' => $user->email,
                'email_sent' => $emailSent
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            Log::error('Invoice creation failed: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to create invoice. Please try again.'
            ], 500);
        }
    }

    /**
     * Initiate EveryPay payment for wallet deposit
     */
    public function initiateEveryPayPayment(Request $request)
    {
        try {
            $user = Auth::user();

            $validated = $request->validate([
                'amount' => 'required|numeric|min:1|max:10000',
                'payment_method' => 'required|string|in:onlineBanking'
            ]);

            // Get financial settings for fee calculation
            $financialSettings = \App\Models\FinancialSettings::getActive();
            $fee = $financialSettings ? $financialSettings->online_banking_fee_after : 1.00;
            $totalAmount = $validated['amount'] + $fee;

            $everyPayService = new EveryPayService();

//            $result = $everyPayService->initiateCITPayment([
//                'amount' => $validated['amount'],
//                'order_reference' => 'SP-DEP-' . time() . '-' . Str::random(8)
//            ]);
            $result = $everyPayService->initiateOneOffPayment($totalAmount);

            if (!$result['success']) {
                return response()->json([
                    'success' => false,
                    'message' => $result['error']
                ], 400);
            }

            // Store payment record
            $payment = EveryPayPayment::create([
                'user_id' => $user->id,
                'payment_reference' => $result['data']['payment_reference'],
                'order_reference' => $result['data']['order_reference'],
                'amount' => $validated['amount'],
                'currency' => 'EUR',
                'payment_state' => $result['data']['payment_state'],
                'payment_data' => $result['data'],
                'payment_created_at' => $result['data']['payment_created_at']
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Payment initiated successfully',
                'payment_reference' => $result['data']['payment_reference'],
                'redirect_url' => $result['redirect_url']
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            Log::error('EveryPay payment initiation failed: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to initiate payment. Please try again.'
            ], 500);
        }
    }

    /**
     * Handle EveryPay callback notification
     */
    public function everyPayCallback(Request $request)
    {
        try {
            $everyPayService = new EveryPayService();

            $result = $everyPayService->processCallback($request->all());

            if (!$result['success'])
            {
                Log::error('EveryPay callback processing failed', [
                    'error' => $result['error'],
                    'callback_data' => $request->all()
                ]);

                return response()->json(['success' => false, 'error' => $result['error']], 400);
            }

            // Find and update payment record
            $payment = EveryPayPayment::where('payment_reference', $result['payment_reference'])->first();

            if ($payment)
            {
                $payment->update([
                    'payment_state' => $result['payment_state'],
                    'event_name' => $result['event_name'],
                    'callback_data' => $request->all(),
                    'processed_at' => now()
                ]);

                // If payment is completed, update user balance
                if ($result['payment_state'] === 'completed' || $result['payment_state'] === 'settled')
                {
                    $user = $payment->user;
                    $baseAmount = $payment->amount; // This is the base amount without fee
                    $user->balance += $baseAmount;
                    $user->save();

                    // Create wallet transaction record
                    WalletTransaction::create([
                        'user_id' => $user->id,
                        'type' => 'deposit',
                        'amount' => $baseAmount,
                        'balance_before' => $user->balance - $baseAmount,
                        'balance_after' => $user->balance,
                        'status' => 'completed',
                        'description' => 'Deposit via EveryPay - ' . $payment->payment_reference,
                        'metadata' => [
                            'payment_reference' => $payment->payment_reference,
                            'order_reference' => $payment->order_reference,
                            'payment_method' => 'everypay',
                            'base_amount' => $baseAmount,
                            'fee' => $payment->metadata['fee'] ?? 0,
                            'total_paid' => $payment->metadata['total_amount'] ?? $baseAmount
                        ]
                    ]);
                }
            }

            // Redirect based on payment status
            if ($result['payment_state'] === 'completed' || $result['payment_state'] === 'settled') {
                return Inertia::render('Wallet/EveryPaySuccess', [
                    'payment' => [
                        'reference' => $payment->payment_reference,
                        'amount' => $payment->amount,
                        'status' => $payment->payment_state,
                        'created_at' => $payment->created_at
                    ]
                ]);
            } else {
                // Payment failed, cancelled, or other non-success status
                return Inertia::render('Wallet/EveryPayFailure', [
                    'payment' => [
                        'reference' => $payment->payment_reference,
                        'amount' => $payment->amount,
                        'status' => $payment->payment_state,
                        'created_at' => $payment->created_at
                    ]
                ]);
            }

        } catch (\Exception $e) {
            Log::error('EveryPay callback exception', [
                'error' => $e->getMessage(),
                'callback_data' => $request->all()
            ]);
            return response()->json(['success' => false, 'error' => 'Callback processing failed'], 500);
        }
    }

    /**
     * Handle EveryPay payment success redirect
     */
    public function everyPaySuccess(Request $request, $payment_reference)
    {
        try {
            $payment = EveryPayPayment::where('payment_reference', $payment_reference)->first();

            if (!$payment) {
                return redirect()->route('wallet.index')->withErrors(['error' => 'Payment not found']);
            }

            $user = Auth::user();

            if ($payment->user_id !== $user->id) {
                return redirect()->route('wallet.index')->withErrors(['error' => 'Unauthorized access']);
            }

            return Inertia::render('Wallet/EveryPaySuccess', [
                'payment' => [
                    'reference' => $payment->payment_reference,
                    'amount' => $payment->amount,
                    'status' => $payment->payment_state,
                    'created_at' => $payment->created_at
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('EveryPay success page error', [
                'payment_reference' => $payment_reference,
                'error' => $e->getMessage()
            ]);
            return redirect()->route('wallet.index')->withErrors(['error' => 'An error occurred']);
        }
    }

    /**
     * Handle EveryPay payment failure redirect
     */
    public function everyPayFailure(Request $request, $payment_reference)
    {
        try {
            $payment = EveryPayPayment::where('payment_reference', $payment_reference)->first();

            if (!$payment) {
                return redirect()->route('wallet.index')->withErrors(['error' => 'Payment not found']);
            }

            $user = Auth::user();

            if ($payment->user_id !== $user->id) {
                return redirect()->route('wallet.index')->withErrors(['error' => 'Unauthorized access']);
            }

            return Inertia::render('Wallet/EveryPayFailure', [
                'payment' => [
                    'reference' => $payment->payment_reference,
                    'amount' => $payment->amount,
                    'status' => $payment->payment_state,
                    'created_at' => $payment->created_at
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('EveryPay failure page error', [
                'payment_reference' => $payment_reference,
                'error' => $e->getMessage()
            ]);
            return redirect()->route('wallet.index')->withErrors(['error' => 'An error occurred']);
        }
    }
}
