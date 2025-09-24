<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Models\WalletTransaction;
use App\Models\TransactionReceipt;
use App\Models\WalletInvoice;
use App\Models\Notification;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ResetWalletData extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'wallet:reset {--force : Skip confirmation prompt}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Remove all wallet transactions and reset all user wallet balances to 0';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        if (!$this->option('force')) {
            $this->warn('⚠️  WARNING: This will permanently delete ALL wallet data!');
            $this->warn('This includes:');
            $this->warn('- All wallet transactions');
            $this->warn('- All wallet invoices');
            $this->warn('- All transaction receipts');
            $this->warn('- All wallet-related notifications');
            $this->warn('- All user wallet balances will be reset to 0');
            
            if (!$this->confirm('Are you absolutely sure you want to proceed?')) {
                $this->info('Operation cancelled.');
                return 0;
            }
        }

        $this->info('Starting wallet data reset process...');

        try {
            DB::transaction(function () {
                $this->deleteWalletRelatedData();
                $this->resetWalletBalances();
            });

            $this->info('✅ All wallet data has been successfully reset.');
            $this->info('All user wallet balances have been set to 0.');
            return 0;

        } catch (\Exception $e) {
            $this->error('❌ An error occurred during wallet reset: ' . $e->getMessage());
            return 1;
        }
    }

    /**
     * Delete all wallet-related data
     */
    private function deleteWalletRelatedData()
    {
        $this->info('Deleting wallet-related data...');

        // Delete wallet transactions
        $walletTransactionCount = WalletTransaction::count();
        if ($walletTransactionCount > 0) {
            $this->info("Deleting {$walletTransactionCount} wallet transactions...");
            WalletTransaction::query()->delete();
        } else {
            $this->info('No wallet transactions found to delete.');
        }

        // Delete wallet invoices
        $walletInvoiceCount = WalletInvoice::count();
        if ($walletInvoiceCount > 0) {
            $this->info("Deleting {$walletInvoiceCount} wallet invoices...");
            WalletInvoice::query()->delete();
        } else {
            $this->info('No wallet invoices found to delete.');
        }

        // Delete transaction receipts
        $receiptsCount = TransactionReceipt::count();
        if ($receiptsCount > 0) {
            $this->info("Deleting {$receiptsCount} transaction receipts...");
            TransactionReceipt::query()->delete();
        } else {
            $this->info('No transaction receipts found to delete.');
        }

        // Delete wallet-related notifications
        $notificationsCount = Notification::where('type', 'LIKE', '%wallet%')
            ->orWhere('type', 'LIKE', '%deposit%')
            ->orWhere('type', 'LIKE', '%withdraw%')
            ->orWhere('metadata', 'LIKE', '%wallet%')
            ->count();
        
        if ($notificationsCount > 0) {
            $this->info("Deleting {$notificationsCount} wallet-related notifications...");
            Notification::where('type', 'LIKE', '%wallet%')
                ->orWhere('type', 'LIKE', '%deposit%')
                ->orWhere('type', 'LIKE', '%withdraw%')
                ->orWhere('metadata', 'LIKE', '%wallet%')
                ->delete();
        } else {
            $this->info('No wallet-related notifications found to delete.');
        }
    }

    /**
     * Reset all user wallet balances to 0
     */
    private function resetWalletBalances()
    {
        $this->info('Resetting user wallet balances...');

        $usersWithBalance = User::where('balance', '!=', 0)->count();
        
        if ($usersWithBalance > 0) {
            $this->info("Resetting wallet balances for {$usersWithBalance} users...");
            User::query()->update(['balance' => 0]);
        } else {
            $this->info('No users with non-zero balances found.');
        }

        // Verify the reset
        $remainingNonZeroBalances = User::where('balance', '!=', 0)->count();
        if ($remainingNonZeroBalances === 0) {
            $this->info('✅ All wallet balances have been successfully reset to 0.');
        } else {
            $this->warn("⚠️  Warning: {$remainingNonZeroBalances} users still have non-zero balances.");
        }
    }
}