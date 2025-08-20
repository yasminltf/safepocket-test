<?php

namespace App\Console\Commands;

use App\Mail\SellerReceiptMail;
use App\Mail\TransactionReceiptMail;
use App\Mail\TransactionInvoiceMail;
use App\Mail\TransactionNotificationMail;
use App\Mail\SellerPaymentNotificationMail;
use App\Mail\ShippingNotificationMail;
use App\Mail\WithdrawalRequestMail;
use App\Mail\WithdrawalApprovedMail;
use App\Mail\WithdrawalRejectedMail;
use App\Mail\SupportTicketReplyMail;
use App\Mail\ContactMessageMail;
use App\Mail\CommissionConfigChangeMail;
use App\Mail\FeeDeductionConfigChangeMail;
use App\Mail\AccountDeletionVerificationMail;
use App\Mail\SocialLoginNotificationMail;
use App\Mail\EmailVerificationMail;
use App\Mail\PasswordChanged;
use App\Mail\SignUpVerification;
use App\Mail\WalletInvoiceMail;
use App\Models\TransactionReceipt;
use App\Models\Transaction;
use App\Models\TransactionInvoice;
use App\Models\User;
use App\Models\Product;
use App\Models\Category;
use App\Models\ShippingCompany;
use App\Models\SupportTicket;
use App\Models\CommissionConfig;
use App\Models\FeeDeductionConfig;
use App\Models\WalletInvoice;
use App\Models\WalletTransaction;
use App\TransactionStatus;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;

class SendTestEmail extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'mail:test 
                            {email : The email address to send the test email to}
                            {type : The type of email to send (seller-receipt, transaction-receipt, transaction-invoice, transaction-notification, seller-payment-notification, shipping-notification, withdrawal-request, withdrawal-approved, withdrawal-rejected, support-ticket-reply, contact-message, commission-config-change, fee-deduction-config-change, account-deletion-verification, social-login-notification, email-verification, signup-verification, password-changed, wallet-invoice)}
                            {--user-id= : Specific user ID to use for the test (optional)}
                            {--force : Force sending even if in production}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send test emails with fake transaction data for testing purposes';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $email = $this->argument('email');
        $type = $this->argument('type');
        $userId = $this->option('user-id');
        $force = $this->option('force');

        // Safety check for production
        if (app()->environment('production') && !$force) {
            $this->error('This command cannot be run in production without --force flag');
            return 1;
        }

        // Validate email
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->error('Invalid email address provided');
            return 1;
        }

        // Validate email type
        $validTypes = [
            'seller-receipt', 'transaction-receipt', 'transaction-invoice', 
            'transaction-notification', 'seller-payment-notification', 
            'shipping-notification', 'withdrawal-request', 'withdrawal-approved', 
            'withdrawal-rejected', 'support-ticket-reply', 'contact-message', 
            'commission-config-change', 'fee-deduction-config-change', 
            'account-deletion-verification', 'social-login-notification', 
            'email-verification', 'signup-verification', 'password-changed', 
            'wallet-invoice'
        ];

        if (!in_array($type, $validTypes)) {
            $this->error('Invalid email type. Valid types are: ' . implode(', ', $validTypes));
            return 1;
        }

        $this->info("Preparing to send test {$type} email to {$email}...");

        try {
            // Create or get test user
            $user = $this->getOrCreateTestUser($userId);
            
            // Send the email based on type
            $this->sendTestEmail($type, $user, $email);
            
            $this->info("✅ Test {$type} email sent successfully to {$email}!");
            return 0;
            
        } catch (\Exception $e) {
            $this->error("❌ Failed to send test email: " . $e->getMessage());
            $this->error("Stack trace: " . $e->getTraceAsString());
            return 1;
        }
    }

    /**
     * Get or create a test user
     */
    private function getOrCreateTestUser($userId = null)
    {
        if ($userId) {
            $user = User::find($userId);
            if (!$user) {
                throw new \Exception("User with ID {$userId} not found");
            }
            return $user;
        }

        // Create a test user if none exists
        $user = User::where('email', 'like', '%test%')->first();
        
        if (!$user) {
            $faker = Faker::create();
            
            $user = User::create([
                'name' => 'Test User',
                'email' => 'test.user@safepocket.test',
                'username' => 'testuser',
                'password' => bcrypt('password'),
                'email_verified_at' => now(),
                'terms_accepted_at' => now(),
                'balance' => 1000.00,
                'locale' => 'en',
            ]);
        }

        return $user;
    }

    /**
     * Send test email based on type
     */
    private function sendTestEmail($type, $user, $email)
    {
        switch ($type) {
            case 'seller-receipt':
                $this->sendSellerReceiptTest($user, $email);
                break;
            case 'transaction-receipt':
                $this->sendTransactionReceiptTest($user, $email);
                break;
            case 'transaction-invoice':
                $this->sendTransactionInvoiceTest($user, $email);
                break;
            case 'transaction-notification':
                $this->sendTransactionNotificationTest($user, $email);
                break;
            case 'seller-payment-notification':
                $this->sendSellerPaymentNotificationTest($user, $email);
                break;
            case 'shipping-notification':
                $this->sendShippingNotificationTest($user, $email);
                break;
            case 'withdrawal-request':
                $this->sendWithdrawalRequestTest($user, $email);
                break;
            case 'withdrawal-approved':
                $this->sendWithdrawalApprovedTest($user, $email);
                break;
            case 'withdrawal-rejected':
                $this->sendWithdrawalRejectedTest($user, $email);
                break;
            case 'support-ticket-reply':
                $this->sendSupportTicketReplyTest($user, $email);
                break;
            case 'contact-message':
                $this->sendContactMessageTest($user, $email);
                break;
            case 'commission-config-change':
                $this->sendCommissionConfigChangeTest($user, $email);
                break;
            case 'fee-deduction-config-change':
                $this->sendFeeDeductionConfigChangeTest($user, $email);
                break;
            case 'account-deletion-verification':
                $this->sendAccountDeletionVerificationTest($user, $email);
                break;
            case 'social-login-notification':
                $this->sendSocialLoginNotificationTest($user, $email);
                break;
            case 'email-verification':
                $this->sendEmailVerificationTest($user, $email);
                break;
            case 'signup-verification':
                $this->sendSignupVerificationTest($user, $email);
                break;
            case 'password-changed':
                $this->sendPasswordChangedTest($user, $email);
                break;
            case 'wallet-invoice':
                $this->sendWalletInvoiceTest($user, $email);
                break;
        }
    }

    /**
     * Send seller receipt test email
     */
    private function sendSellerReceiptTest($user, $email)
    {
        $faker = Faker::create();
        
        // Create fake transaction with product
        $transaction = $this->createFakeTransaction($user);
        $product = $transaction->product;
        
        // Create fake wallet transaction
        $walletTransaction = WalletTransaction::create([
            'user_id' => $user->id,
            'type' => 'payment_received',
            'amount' => $faker->randomFloat(2, 50, 500),
            'balance_before' => $user->balance,
            'balance_after' => $user->balance + $faker->randomFloat(2, 50, 500),
            'status' => 'completed',
            'description' => 'Payment received for transaction',
            'related_transaction_id' => $transaction->id,
            'processed_at' => now(),
        ]);

        // Create fake receipt
        $receipt = TransactionReceipt::create([
            'user_id' => $user->id,
            'transaction_id' => $transaction->id,
            'wallet_transaction_id' => $walletTransaction->id,
            'amount' => $faker->randomFloat(2, 50, 500),
            'receipt_number' => TransactionReceipt::generateReceiptNumber(),
            'payment_method' => 'bank_transfer',
            'metadata' => [
                'buyer_name' => $faker->name,
                'seller_payout' => [
                    'productPrice' => $faker->randomFloat(2, 40, 400),
                    'shippingCost' => $faker->randomFloat(2, 5, 25),
                    'shippingPaidBy' => $faker->randomElement(['buyer', 'seller']),
                ],
                'seller_commission_deducted' => $faker->randomFloat(2, 2, 20),
            ],
            'generated_at' => now(),
        ]);

        // Send the email
        Mail::to($email)->send(new SellerReceiptMail($receipt));
        
        // Clean up test data (order matters due to foreign key constraints)
        $receipt->delete();
        $walletTransaction->delete();
        $transaction->delete();
        $product->delete();
    }

    /**
     * Send transaction receipt test email
     */
    private function sendTransactionReceiptTest($user, $email)
    {
        $faker = Faker::create();
        
        $transaction = $this->createFakeTransaction($user);
        $product = $transaction->product;
        
        // Create fake wallet transaction
        $walletTransaction = WalletTransaction::create([
            'user_id' => $user->id,
            'type' => 'transaction_payment',
            'amount' => $faker->randomFloat(2, 50, 500),
            'balance_before' => $user->balance,
            'balance_after' => $user->balance - $faker->randomFloat(2, 50, 500),
            'status' => 'completed',
            'description' => 'Transaction payment',
            'related_transaction_id' => $transaction->id,
            'processed_at' => now(),
        ]);
        
        $receipt = TransactionReceipt::create([
            'user_id' => $user->id,
            'transaction_id' => $transaction->id,
            'wallet_transaction_id' => $walletTransaction->id,
            'amount' => $faker->randomFloat(2, 50, 500),
            'receipt_number' => TransactionReceipt::generateReceiptNumber(),
            'payment_method' => 'credit_card',
            'metadata' => [
                'buyer_name' => $faker->name,
                'product_details' => $product->title,
            ],
            'generated_at' => now(),
        ]);

        Mail::to($email)->send(new TransactionReceiptMail($receipt));
        
        // Clean up
        $receipt->delete();
        $walletTransaction->delete();
        $transaction->delete();
        $product->delete();
    }

    /**
     * Send transaction invoice test email
     */
    private function sendTransactionInvoiceTest($user, $email)
    {
        $faker = Faker::create();
        
        $transaction = $this->createFakeTransaction($user);
        $product = $transaction->product;
        
        // Create a proper TransactionInvoice model
        $invoice = TransactionInvoice::create([
            'user_id' => $user->id,
            'transaction_id' => $transaction->id,
            'amount' => $faker->randomFloat(2, 50, 500),
            'invoice_number' => TransactionInvoice::generateInvoiceNumber(),
            'status' => 'pending',
            'payment_method' => 'invoice',
            'expires_at' => now()->addDays(30),
            'sent_at' => now(),
            'metadata' => [
                'user_email' => $user->email,
                'user_name' => $user->name,
                'transaction_id' => $transaction->id,
                'product_title' => $product->title,
                'payment_breakdown' => [
                    'product_price' => $faker->randomFloat(2, 40, 400),
                    'shipping_cost' => $faker->randomFloat(2, 5, 25),
                    'platform_fee' => $faker->randomFloat(2, 2, 20),
                    'total' => $faker->randomFloat(2, 50, 500),
                ],
                'created_via' => 'test_command'
            ]
        ]);

        Mail::to($email)->send(new TransactionInvoiceMail($invoice));
        
        // Clean up (order matters due to foreign key constraints)
        $invoice->delete();
        $transaction->delete();
        $product->delete();
    }

    /**
     * Send transaction notification test email
     */
    private function sendTransactionNotificationTest($user, $email)
    {
        $faker = Faker::create();
        
        $transaction = $this->createFakeTransaction($user);
        $product = $transaction->product;
        
        $notificationData = [
            'transaction' => $transaction,
            'product' => $product,
            'user' => $user,
            'type' => 'payment_received',
            'message' => 'Payment has been received for your transaction',
            'amount' => $faker->randomFloat(2, 50, 500),
        ];

        Mail::to($email)->send(new TransactionNotificationMail($transaction, $user, $user, 'payment_received'));
        
        // Clean up
        $product->delete();
        $transaction->delete();
    }

    /**
     * Send seller payment notification test email
     */
    private function sendSellerPaymentNotificationTest($user, $email)
    {
        $faker = Faker::create();
        
        $transaction = $this->createFakeTransaction($user);
        $product = $transaction->product;
        
        $notificationData = [
            'transaction' => $transaction,
            'product' => $product,
            'user' => $user,
            'amount' => $faker->randomFloat(2, 50, 500),
            'payment_method' => 'bank_transfer',
            'estimated_arrival' => now()->addDays(2),
        ];

        Mail::to($email)->send(new SellerPaymentNotificationMail($transaction, $user, $user, [
            'amount' => $faker->randomFloat(2, 50, 500),
            'payment_method' => 'bank_transfer',
            'estimated_arrival' => now()->addDays(2),
        ]));
        
        // Clean up
        $product->delete();
        $transaction->delete();
    }

    /**
     * Send shipping notification test email
     */
    private function sendShippingNotificationTest($user, $email)
    {
        $faker = Faker::create();
        
        $transaction = $this->createFakeTransaction($user);
        $product = $transaction->product;
        
        $shippingData = [
            'transaction' => $transaction,
            'product' => $product,
            'user' => $user,
            'tracking_number' => 'TRK' . $faker->numberBetween(100000, 999999),
            'shipping_company' => 'Test Shipping Co.',
            'estimated_delivery' => now()->addDays(3),
            'shipping_cost' => $faker->randomFloat(2, 5, 25),
        ];

        Mail::to($email)->send(new ShippingNotificationMail($transaction, $user, $user));
        
        // Clean up
        $product->delete();
        $transaction->delete();
    }

    /**
     * Send withdrawal request test email
     */
    private function sendWithdrawalRequestTest($user, $email)
    {
        $faker = Faker::create();
        
        $withdrawal = WalletTransaction::create([
            'user_id' => $user->id,
            'type' => 'withdraw',
            'amount' => $faker->randomFloat(2, 100, 1000),
            'balance_before' => $user->balance,
            'balance_after' => $user->balance - $faker->randomFloat(2, 100, 1000),
            'status' => 'pending',
            'description' => 'Withdrawal request to bank account',
            'metadata' => [
                'bank_account' => [
                    'account_number' => $faker->bankAccountNumber,
                    'bank_name' => $faker->company,
                    'account_holder' => $user->name,
                ],
                'reference' => 'WTH' . $faker->numberBetween(100000, 999999),
            ],
        ]);

        Mail::to($email)->send(new WithdrawalRequestMail($withdrawal));
        
        // Clean up
        $withdrawal->delete();
    }

    /**
     * Send withdrawal approved test email
     */
    private function sendWithdrawalApprovedTest($user, $email)
    {
        $faker = Faker::create();
        
        $withdrawal = WalletTransaction::create([
            'user_id' => $user->id,
            'type' => 'withdraw',
            'amount' => $faker->randomFloat(2, 100, 1000),
            'balance_before' => $user->balance,
            'balance_after' => $user->balance - $faker->randomFloat(2, 100, 1000),
            'status' => 'approved',
            'description' => 'Withdrawal approved and processed',
            'metadata' => [
                'approved_at' => now(),
                'reference' => 'WTH' . $faker->numberBetween(100000, 999999),
                'estimated_arrival' => now()->addDays(2),
            ],
            'processed_at' => now(),
        ]);

        Mail::to($email)->send(new WithdrawalApprovedMail($withdrawal));
        
        // Clean up
        $withdrawal->delete();
    }

    /**
     * Send withdrawal rejected test email
     */
    private function sendWithdrawalRejectedTest($user, $email)
    {
        $faker = Faker::create();
        
        $withdrawal = WalletTransaction::create([
            'user_id' => $user->id,
            'type' => 'withdraw',
            'amount' => $faker->randomFloat(2, 100, 1000),
            'balance_before' => $user->balance,
            'balance_after' => $user->balance,
            'status' => 'rejected',
            'description' => 'Withdrawal request rejected',
            'metadata' => [
                'rejected_at' => now(),
                'reference' => 'WTH' . $faker->numberBetween(100000, 999999),
                'reason' => 'Insufficient funds in bank account',
            ],
        ]);

        Mail::to($email)->send(new WithdrawalRejectedMail($withdrawal));
        
        // Clean up
        $withdrawal->delete();
    }

    /**
     * Send support ticket reply test email
     */
    private function sendSupportTicketReplyTest($user, $email)
    {
        $faker = Faker::create();
        
        $ticketData = [
            'user' => $user,
            'ticket' => (object) [
                'id' => $faker->numberBetween(1000, 9999),
                'subject' => 'Test Support Ticket',
                'status' => 'open',
            ],
            'reply' => (object) [
                'message' => 'This is a test reply to your support ticket.',
                'created_at' => now(),
                'agent_name' => 'Support Team',
            ],
        ];

        // Create fake support ticket and message
        $ticket = (object) [
            'id' => $faker->numberBetween(1000, 9999),
            'title' => 'Test Support Ticket',
            'status' => 'open',
        ];
        
        $message = (object) [
            'message' => 'This is a test reply to your support ticket.',
            'created_at' => now(),
            'agent_name' => 'Support Team',
        ];

        Mail::to($email)->send(new SupportTicketReplyMail($ticket, $message));
    }

    /**
     * Send contact message test email
     */
    private function sendContactMessageTest($user, $email)
    {
        $faker = Faker::create();
        
        $contactData = [
            'name' => $faker->name,
            'email' => $faker->email,
            'subject' => 'Test Contact Message',
            'message' => 'This is a test contact message for testing purposes.',
            'phone' => $faker->phoneNumber,
        ];

        Mail::to($email)->send(new ContactMessageMail($contactData['email'], $contactData['message']));
    }

    /**
     * Send commission config change test email
     */
    private function sendCommissionConfigChangeTest($user, $email)
    {
        $faker = Faker::create();
        
        $configData = [
            'user' => $user,
            'old_value' => $faker->randomFloat(2, 2, 5),
            'new_value' => $faker->randomFloat(2, 3, 6),
            'change_type' => 'commission_rate',
            'effective_date' => now()->addDays(7),
        ];

        // Create fake commission config
        $commissionConfig = (object) [
            'platform_fee_rate' => $faker->randomFloat(4, 0.02, 0.06),
            'min_amount' => $faker->randomFloat(2, 10, 50),
            'max_amount' => $faker->randomFloat(2, 1000, 5000),
            'minimum_fee' => $faker->randomFloat(2, 1, 5),
            'effective_from' => now()->addDays(7),
        ];

        Mail::to($email)->send(new CommissionConfigChangeMail($commissionConfig, $user));
    }

    /**
     * Send fee deduction config change test email
     */
    private function sendFeeDeductionConfigChangeTest($user, $email)
    {
        $faker = Faker::create();
        
        $configData = [
            'user' => $user,
            'old_value' => $faker->randomFloat(2, 1, 3),
            'new_value' => $faker->randomFloat(2, 1.5, 3.5),
            'change_type' => 'fee_rate',
            'effective_date' => now()->addDays(7),
        ];

        // Create fake fee deduction config
        $feeConfig = (object) [
            'fee_rate' => $faker->randomFloat(4, 0.01, 0.03),
            'effective_from' => now()->addDays(7),
        ];

        Mail::to($email)->send(new FeeDeductionConfigChangeMail($feeConfig, $user));
    }

    /**
     * Send account deletion verification test email
     */
    private function sendAccountDeletionVerificationTest($user, $email)
    {
        $deletionData = [
            'user' => $user,
            'verification_token' => 'test_token_' . uniqid(),
            'deletion_requested_at' => now(),
            'deletion_date' => now()->addDays(30),
        ];

        Mail::to($email)->send(new AccountDeletionVerificationMail($user, $deletionData['verification_token']));
    }

    /**
     * Send social login notification test email
     */
    private function sendSocialLoginNotificationTest($user, $email)
    {
        $socialData = [
            'user' => $user,
            'provider' => 'Google',
            'login_time' => now(),
            'ip_address' => '192.168.1.1',
            'device_info' => 'Chrome on Windows',
        ];

        Mail::to($email)->send(new SocialLoginNotificationMail($user, $socialData['provider'], true));
    }

    /**
     * Send email verification test email
     */
    private function sendEmailVerificationTest($user, $email)
    {
        $verificationData = [
            'user' => $user,
            'verification_url' => 'https://safepocket.eu/verify-email?token=test_token',
        ];

        Mail::to($email)->send(new EmailVerificationMail($user, $verificationData['verification_url']));
    }

    /**
     * Send signup verification test email
     */
    private function sendSignupVerificationTest($user, $email)
    {
        $verificationData = [
            'user' => $user,
            'verification_url' => 'https://safepocket.eu/verify-signup?token=test_token',
        ];

        Mail::to($email)->send(new SignUpVerification($verificationData['verification_url']));
    }

    /**
     * Send password changed test email
     */
    private function sendPasswordChangedTest($user, $email)
    {
        $passwordData = [
            'user' => $user,
            'changed_at' => now(),
            'ip_address' => '192.168.1.1',
            'device_info' => 'Chrome on Windows',
        ];

        Mail::to($email)->send(new PasswordChanged($user, false));
    }

    /**
     * Send wallet invoice test email
     */
    private function sendWalletInvoiceTest($user, $email)
    {
        $faker = Faker::create();
        
        $invoiceData = [
            'user' => $user,
            'invoice_number' => 'WAL-INV-' . $faker->numberBetween(10000, 99999),
            'amount' => $faker->randomFloat(2, 50, 500),
            'description' => 'Test wallet transaction',
            'created_at' => now(),
            'due_date' => now()->addDays(7),
        ];

        // Create fake wallet invoice
        $walletInvoice = (object) [
            'id' => $faker->numberBetween(1000, 9999),
            'invoice_number' => $invoiceData['invoice_number'],
            'amount' => $invoiceData['amount'],
            'description' => $invoiceData['description'],
            'created_at' => $invoiceData['created_at'],
            'due_date' => $invoiceData['due_date'],
            'user' => $user,
        ];

        Mail::to($email)->send(new WalletInvoiceMail($walletInvoice));
    }

    /**
     * Create a fake transaction with product for testing
     */
    private function createFakeTransaction($user)
    {
        $faker = Faker::create();
        
        // First create a product without transaction_id
        $product = $this->createFakeProduct(null);
        
        // Get or create a shipping company
        $shippingCompany = ShippingCompany::first() ?: ShippingCompany::create([
            'name' => 'Test Shipping Co.',
            'price' => $faker->randomFloat(2, 5, 25),
            'delivery_time' => '3-5 business days',
        ]);
        
        // Then create transaction with the product_id
        $transaction = Transaction::create([
            'buyer_id' => $user->id,
            'seller_id' => $user->id,
            'created_by_user_id' => $user->id,
            'product_id' => $product->id,
            'type' => 'private',
            'status' => TransactionStatus::COMPLETED->value,
            'reference_code' => 'TXN-' . $faker->numberBetween(100000, 999999),
            'payment_completed_at' => now(),
            'shipping_company_id' => $shippingCompany->id,
        ]);
        
        // Update the product with the transaction_id
        $product->update(['transaction_id' => $transaction->id]);
        
        return $transaction;
    }

    /**
     * Create a fake product for testing
     */
    private function createFakeProduct($transaction)
    {
        $faker = Faker::create();
        
        // Get or create a category
        $category = Category::first() ?: Category::create([
            'name' => 'Test Category',
            'description' => 'Test category for testing',
        ]);
        
        return Product::create([
            'transaction_id' => $transaction ? $transaction->id : null,
            'category_id' => $category->id,
            'title' => $faker->sentence(3),
            'condition' => 'new',
            'price' => $faker->randomFloat(2, 20, 200),
            'description' => $faker->paragraph,
            'is_active' => true,
        ]);
    }
}
