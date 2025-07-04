<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;

class AddWalletBalance extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'wallet:add-balance {user_id} {amount}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Add balance to a user wallet';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $userId = $this->argument('user_id');
        $amount = (float) $this->argument('amount');

        $user = User::find($userId);
        
        if (!$user) {
            $this->error("User with ID {$userId} not found.");
            return 1;
        }

        $oldBalance = $user->balance;
        $user->balance += $amount;
        $user->save();

        $this->info("Successfully added €{$amount} to {$user->name}'s wallet.");
        $this->info("Old balance: €{$oldBalance}");
        $this->info("New balance: €{$user->balance}");

        return 0;
    }
} 