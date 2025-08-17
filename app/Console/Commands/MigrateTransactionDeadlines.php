<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Transaction;
use App\TransactionDeadlineService;

class MigrateTransactionDeadlines extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'transactions:migrate-deadlines';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Migrate existing transactions to use the new deadline system';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting migration of transaction deadlines...');

        $transactions = Transaction::whereNotNull('confirmation_deadline')
            ->orWhereNotNull('payment_deadline')
            ->get();

        $this->info("Found {$transactions->count()} transactions to migrate.");

        $bar = $this->output->createProgressBar($transactions->count());
        $bar->start();

        foreach ($transactions as $transaction) {
            try {
                $this->migrateTransaction($transaction);
                $bar->advance();
            } catch (\Exception $e) {
                $this->error("Failed to migrate transaction {$transaction->id}: " . $e->getMessage());
            }
        }

        $bar->finish();
        $this->newLine();
        $this->info('Migration completed successfully!');
    }

    /**
     * Migrate a single transaction to use the new deadline system
     */
    private function migrateTransaction(Transaction $transaction)
    {
        $deadlineData = [];

        // Migrate confirmation deadline
        if ($transaction->confirmation_deadline) {
            $hours = $this->calculateHoursFromDeadline($transaction->confirmation_deadline);
            $deadlineData['confirmation'] = $hours . 'h';
        }

        // Migrate payment deadline
        if ($transaction->payment_deadline) {
            $hours = $this->calculateHoursFromDeadline($transaction->payment_deadline);
            $deadlineData['payment'] = $hours . 'h';
        }

        // Add shipping deadline if shipping_time exists
        if ($transaction->shipping_time) {
            $deadlineData['shipping'] = $transaction->shipping_time . 'h';
        }

        // Create deadlines using the service
        if (!empty($deadlineData)) {
            TransactionDeadlineService::createDeadlines($transaction, $deadlineData);
        }
    }

    /**
     * Calculate hours from a deadline timestamp
     */
    private function calculateHoursFromDeadline($deadline)
    {
        $now = now();
        $diff = $deadline->diffInHours($now);
        
        // If deadline is in the past, use 1 hour as default
        if ($deadline->isPast()) {
            return 1;
        }
        
        return max(1, $diff);
    }
}
