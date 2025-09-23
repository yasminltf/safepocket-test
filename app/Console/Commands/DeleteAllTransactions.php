<?php

namespace App\Console\Commands;

use App\Models\Transaction;
use App\Models\WalletTransaction;
use App\Models\PaymentDetails;
use App\Models\TransactionShipping;
use App\Models\TransactionDeliveryDetails;
use App\Models\TransactionDeadline;
use App\Models\Message;
use App\Models\UserFeedback;
use App\Models\Dispute;
use App\Models\TransactionHistory;
use App\Models\DiscountCodeUsage;
use App\Models\TransactionInvoice;
use App\Models\TransactionReceipt;
use App\Models\EveryPayPayment;
use App\Models\Notification;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class DeleteAllTransactions extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'transactions:delete-all {--force : Skip confirmation prompt}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Delete all transactions and their related data';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        if (!$this->option('force')) {
            $this->warn('⚠️  WARNING: This will permanently delete ALL transactions and related data!');
            $this->warn('This includes:');
            $this->warn('- All transactions');
            $this->warn('- Payment details');
            $this->warn('- Transaction shipping information');
            $this->warn('- Transaction delivery details');
            $this->warn('- Transaction deadlines');
            $this->warn('- Messages related to transactions');
            $this->warn('- User feedbacks');
            $this->warn('- Disputes');
            $this->warn('- Transaction history');
            $this->warn('- Discount code usages');
            $this->warn('- Transaction invoices');
            $this->warn('- Transaction receipts');
            $this->warn('- EveryPay payments');
            $this->warn('- Wallet transactions related to transactions');
            $this->warn('- Notifications related to transactions');
            
            if (!$this->confirm('Are you absolutely sure you want to proceed?')) {
                $this->info('Operation cancelled.');
                return 0;
            }
        }

        $this->info('Starting deletion process...');

        try {
            DB::transaction(function () {
                $this->deleteRelatedData();
                $this->deleteTransactions();
            });

            $this->info('✅ All transactions and related data have been successfully deleted.');
            return 0;

        } catch (\Exception $e) {
            $this->error('❌ An error occurred during deletion: ' . $e->getMessage());
            return 1;
        }
    }

    /**
     * Delete all related data first
     */
    private function deleteRelatedData()
    {
        $this->info('Deleting related data...');

        // Delete wallet transactions related to transactions
        $walletTransactionCount = WalletTransaction::whereNotNull('related_transaction_id')->count();
        if ($walletTransactionCount > 0) {
            $this->info("Deleting {$walletTransactionCount} wallet transactions...");
            WalletTransaction::whereNotNull('related_transaction_id')->delete();
        }

        // Delete payment details
        $paymentDetailsCount = PaymentDetails::count();
        if ($paymentDetailsCount > 0) {
            $this->info("Deleting {$paymentDetailsCount} payment details...");
            PaymentDetails::query()->delete();
        }

        // Delete transaction shipping
        $shippingCount = TransactionShipping::count();
        if ($shippingCount > 0) {
            $this->info("Deleting {$shippingCount} transaction shipping records...");
            TransactionShipping::query()->delete();
        }

        // Delete transaction delivery details
        $deliveryDetailsCount = TransactionDeliveryDetails::count();
        if ($deliveryDetailsCount > 0) {
            $this->info("Deleting {$deliveryDetailsCount} transaction delivery details...");
            TransactionDeliveryDetails::query()->delete();
        }

        // Delete transaction deadlines
        $deadlinesCount = TransactionDeadline::count();
        if ($deadlinesCount > 0) {
            $this->info("Deleting {$deadlinesCount} transaction deadlines...");
            TransactionDeadline::query()->delete();
        }

        // Delete messages related to transactions
        $messagesCount = Message::whereNotNull('transaction_id')->count();
        if ($messagesCount > 0) {
            $this->info("Deleting {$messagesCount} messages related to transactions...");
            Message::whereNotNull('transaction_id')->delete();
        }

        // Delete user feedbacks
        $feedbacksCount = UserFeedback::count();
        if ($feedbacksCount > 0) {
            $this->info("Deleting {$feedbacksCount} user feedbacks...");
            UserFeedback::query()->delete();
        }

        // Delete disputes
        $disputesCount = Dispute::count();
        if ($disputesCount > 0) {
            $this->info("Deleting {$disputesCount} disputes...");
            Dispute::query()->delete();
        }

        // Delete transaction history
        $historyCount = TransactionHistory::count();
        if ($historyCount > 0) {
            $this->info("Deleting {$historyCount} transaction history records...");
            TransactionHistory::query()->delete();
        }

        // Delete discount code usages
        $discountUsagesCount = DiscountCodeUsage::count();
        if ($discountUsagesCount > 0) {
            $this->info("Deleting {$discountUsagesCount} discount code usages...");
            DiscountCodeUsage::query()->delete();
        }

        // Delete transaction invoices
        $invoicesCount = TransactionInvoice::count();
        if ($invoicesCount > 0) {
            $this->info("Deleting {$invoicesCount} transaction invoices...");
            TransactionInvoice::query()->delete();
        }

        // Delete transaction receipts
        $receiptsCount = TransactionReceipt::count();
        if ($receiptsCount > 0) {
            $this->info("Deleting {$receiptsCount} transaction receipts...");
            TransactionReceipt::query()->delete();
        }

        // Delete EveryPay payments
        $everyPayCount = EveryPayPayment::whereNotNull('transaction_id')->count();
        if ($everyPayCount > 0) {
            $this->info("Deleting {$everyPayCount} EveryPay payments...");
            EveryPayPayment::whereNotNull('transaction_id')->delete();
        }

        // Delete notifications related to transactions
        $notificationsCount = Notification::where('type', 'LIKE', '%transaction%')
            ->orWhere('metadata', 'LIKE', '%transaction_id%')
            ->count();
        if ($notificationsCount > 0) {
            $this->info("Deleting {$notificationsCount} transaction-related notifications...");
            Notification::where('type', 'LIKE', '%transaction%')
                ->orWhere('metadata', 'LIKE', '%transaction_id%')
                ->delete();
        }
    }

    /**
     * Delete all transactions
     */
    private function deleteTransactions()
    {
        $transactionCount = Transaction::count();
        
        if ($transactionCount > 0) {
            $this->info("Deleting {$transactionCount} transactions...");
            Transaction::query()->delete();
        } else {
            $this->info('No transactions found to delete.');
        }
    }
}
