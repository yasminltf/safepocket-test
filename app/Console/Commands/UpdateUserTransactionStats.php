<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\TrustedMerchantService;

class UpdateUserTransactionStats extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'users:update-stats {--user-id= : Update stats for specific user}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update transaction statistics for all users or a specific user';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $userId = $this->option('user-id');
        $service = new TrustedMerchantService();

        if ($userId) {
            $user = \App\Models\User::find($userId);
            if (!$user) {
                $this->error("User with ID {$userId} not found.");
                return 1;
            }

            $this->info("Updating stats for user: {$user->name} (ID: {$user->id})");
            $user->updateTransactionStats();
            $this->info("Stats updated successfully.");
        } else {
            $this->info("Updating transaction stats for all users...");
            $service->updateAllUserStats();
            $this->info("All user stats updated successfully.");
        }

        return 0;
    }
}
