<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Transaction;
use App\TransactionStatus;

class TestTransactionStatus extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'transaction:test-status 
                            {transaction_id? : The ID of the transaction to test}
                            {--forward : Move status forward one step}
                            {--backward : Move status backward one step}
                            {--status= : Set to specific status (0-14)}
                            {--list : List all available statuses}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test transaction status changes step by step';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        // List available statuses
        if ($this->option('list')) {
            $this->listStatuses();
            return 0;
        }

        $transactionId = $this->argument('transaction_id');
        
        if (!$transactionId) {
            $this->error("Transaction ID is required unless using --list option.");
            $this->info("Usage examples:");
            $this->line("  • List statuses: php artisan transaction:test-status --list");
            $this->line("  • Check status:  php artisan transaction:test-status 123");
            $this->line("  • Move forward:  php artisan transaction:test-status 123 --forward");
            return 1;
        }
        
        $transaction = Transaction::find($transactionId);

        if (!$transaction) {
            $this->error("Transaction with ID {$transactionId} not found!");
            return 1;
        }

        $this->info("Transaction #{$transaction->id} - Current Status: " . $this->getStatusName($transaction->status));

        // Set specific status
        if ($this->option('status') !== null) {
            $newStatus = (int) $this->option('status');
            if ($newStatus < 0 || $newStatus > 14) {
                $this->error("Invalid status value. Must be between 0-14.");
                return 1;
            }
            
            $oldStatus = $transaction->status;
            $transaction->status = $newStatus;
            $transaction->save();
            
            $this->info("Status changed from " . $this->getStatusName($oldStatus) . " to " . $this->getStatusName($newStatus));
            return 0;
        }

        // Move forward
        if ($this->option('forward')) {
            $newStatus = $this->getNextStatus($transaction->status);
            if ($newStatus === null) {
                $this->error("Cannot move forward from current status: " . $this->getStatusName($transaction->status));
                return 1;
            }
            
            $oldStatus = $transaction->status;
            $transaction->status = $newStatus;
            $transaction->save();
            
            $this->info("Status moved forward from " . $this->getStatusName($oldStatus) . " to " . $this->getStatusName($newStatus));
            return 0;
        }

        // Move backward
        if ($this->option('backward')) {
            $newStatus = $this->getPreviousStatus($transaction->status);
            if ($newStatus === null) {
                $this->error("Cannot move backward from current status: " . $this->getStatusName($transaction->status));
                return 1;
            }
            
            $oldStatus = $transaction->status;
            $transaction->status = $newStatus;
            $transaction->save();
            
            $this->info("Status moved backward from " . $this->getStatusName($oldStatus) . " to " . $this->getStatusName($newStatus));
            return 0;
        }

        // Show current status and available options
        $this->showCurrentStatus($transaction);
        return 0;
    }

    /**
     * List all available statuses
     */
    private function listStatuses()
    {
        $this->info("Available Transaction Statuses:");
        $this->table(
            ['ID', 'Status Name', 'Description'],
            [
                [0, 'PENDING', 'Transaction created, waiting for parties to join'],
                [1, 'WAITING_CONFIRMATION', 'Waiting for buyer and seller confirmation'],
                [2, 'ACCEPTED', 'Transaction accepted, waiting for payment'],
                [3, 'REJECTED', 'Transaction rejected by one of the parties'],
                [4, 'CANCELLED', 'Transaction cancelled'],
                [5, 'COMPLETED', 'Payment completed, waiting for shipping'],
                [6, 'SHIPPED', 'Product shipped by seller'],
                [7, 'DELIVERED', 'Product delivered to buyer'],
                [8, 'EXPIRED', 'Transaction expired'],
                [9, 'DISPUTE', 'Transaction in dispute'],
                [10, 'REFUNDED', 'Transaction refunded'],
                [11, 'CANCELLED_BY_SELLER', 'Cancelled by seller'],
                [12, 'CANCELLED_BY_BUYER', 'Cancelled by buyer'],
                [13, 'CANCELLED_BY_ADMIN', 'Cancelled by admin'],
                [14, 'CANCELLED_BY_SYSTEM', 'Cancelled by system'],
            ]
        );
    }

    /**
     * Get status name from status value
     */
    private function getStatusName($status)
    {
        return match($status) {
            0 => 'PENDING',
            1 => 'WAITING_CONFIRMATION',
            2 => 'ACCEPTED',
            3 => 'REJECTED',
            4 => 'CANCELLED',
            5 => 'COMPLETED',
            6 => 'SHIPPED',
            7 => 'DELIVERED',
            8 => 'EXPIRED',
            9 => 'DISPUTE',
            10 => 'REFUNDED',
            11 => 'CANCELLED_BY_SELLER',
            12 => 'CANCELLED_BY_BUYER',
            13 => 'CANCELLED_BY_ADMIN',
            14 => 'CANCELLED_BY_SYSTEM',
            default => 'UNKNOWN',
        };
    }

    /**
     * Get next status in the normal flow
     */
    private function getNextStatus($currentStatus)
    {
        return match($currentStatus) {
            0 => 1,  // PENDING -> WAITING_CONFIRMATION
            1 => 2,  // WAITING_CONFIRMATION -> ACCEPTED
            2 => 5,  // ACCEPTED -> COMPLETED (payment)
            5 => 6,  // COMPLETED -> SHIPPED
            6 => 7,  // SHIPPED -> DELIVERED
            default => null, // No next status for others
        };
    }

    /**
     * Get previous status in the normal flow
     */
    private function getPreviousStatus($currentStatus)
    {
        return match($currentStatus) {
            1 => 0,  // WAITING_CONFIRMATION -> PENDING
            2 => 1,  // ACCEPTED -> WAITING_CONFIRMATION
            5 => 2,  // COMPLETED -> ACCEPTED
            6 => 5,  // SHIPPED -> COMPLETED
            7 => 6,  // DELIVERED -> SHIPPED
            default => null, // No previous status for others
        };
    }

    /**
     * Show current status and available options
     */
    private function showCurrentStatus($transaction)
    {
        $this->info("\nCurrent Transaction Details:");
        $this->table(
            ['Field', 'Value'],
            [
                ['ID', $transaction->id],
                ['Status', $this->getStatusName($transaction->status) . " ({$transaction->status})"],
                ['Buyer', $transaction->buyer->name ?? 'N/A'],
                ['Seller', $transaction->seller->name ?? 'N/A'],
                ['Product', $transaction->product->name ?? 'N/A'],
                ['Created', $transaction->created_at->format('Y-m-d H:i:s')],
            ]
        );

        $this->info("\nAvailable Commands:");
        $this->line("  • Move forward:  php artisan transaction:test-status {$transaction->id} --forward");
        $this->line("  • Move backward: php artisan transaction:test-status {$transaction->id} --backward");
        $this->line("  • Set status:    php artisan transaction:test-status {$transaction->id} --status=5");
        $this->line("  • List statuses: php artisan transaction:test-status --list");
    }
} 