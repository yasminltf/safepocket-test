<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use App\Models\UserVerification;
use App\Models\VerificationConfig;

class ManageUserVerification extends Command
{
    protected $signature = 'user:verification 
                            {action : Action to perform (status, upgrade, downgrade, approve, reject)}
                            {user_id? : User ID to perform action on}
                            {--level= : Target level for upgrade/downgrade}';

    protected $description = 'Manage user verification levels and status';

    public function handle()
    {
        $action = $this->argument('action');
        $userId = $this->argument('user_id');

        switch ($action) {
            case 'status':
                $this->showStatus($userId);
                break;
            case 'upgrade':
                $this->upgradeUser($userId);
                break;
            case 'downgrade':
                $this->downgradeUser($userId);
                break;
            case 'approve':
                $this->approveVerification($userId);
                break;
            case 'reject':
                $this->rejectVerification($userId);
                break;
            case 'list':
                $this->listAllUsers();
                break;
            default:
                $this->error("Unknown action: {$action}");
                $this->showHelp();
        }
    }

    private function showStatus($userId = null)
    {
        if ($userId) {
            $this->showUserStatus($userId);
        } else {
            $this->listAllUsers();
        }
    }

    private function showUserStatus($userId)
    {
        $user = User::with('verification')->find($userId);
        
        if (!$user) {
            $this->error("User with ID {$userId} not found.");
            return;
        }

        $this->info("=== USER VERIFICATION STATUS ===");
        $this->line("User ID: {$user->id}");
        $this->line("Name: {$user->name}");
        $this->line("Email: {$user->email}");
        $this->line("Current Level: {$user->user_level}");
        $this->line("Email Verified: " . ($user->email_verified_at ? 'Yes' : 'No'));

        if ($user->verification) {
            $verification = $user->verification;
            $this->line("Phone Verified: " . ($verification->phone_verified ? 'Yes' : 'No'));
            $this->line("Biometric Verified: " . ($verification->biometric_verified ? 'Yes' : 'No'));
            $this->line("Address Verified: " . ($verification->address_verified ? 'Yes' : 'No'));
            $this->line("Verification Status: {$verification->verification_status}");
            $this->line("ID Type: " . ($verification->id_type ?: 'None'));
        } else {
            $this->line("No verification record found");
        }

        // Show what's required for next level
        $this->showNextLevelRequirements($user);
    }

    private function showNextLevelRequirements($user)
    {
        $currentLevel = $user->user_level;
        $levels = ['starter', 'intermediate', 'advanced', 'trusted_merchant'];
        $currentIndex = array_search($currentLevel, $levels);
        
        if ($currentIndex < count($levels) - 1) {
            $nextLevel = $levels[$currentIndex + 1];
            $config = VerificationConfig::where('level', $nextLevel)->first();
            
            if ($config) {
                $this->info("\n=== REQUIREMENTS FOR {$nextLevel} LEVEL ===");
                $this->line("Max Transaction Amount: €{$config->max_transaction_amount}");
                $this->line("Max Open Transactions: {$config->max_open_transactions}");
                $this->line("Can Withdraw: " . ($config->can_withdraw_funds ? 'Yes' : 'No'));
                $this->line("Requires Biometric: " . ($config->requires_biometric ? 'Yes' : 'No'));
                $this->line("Requires Address: " . ($config->requires_address_verification ? 'Yes' : 'No'));
                $this->line("Requires ID: " . ($config->requires_id_verification ? 'Yes' : 'No'));
            }
        }
    }

    private function listAllUsers()
    {
        $users = User::with('verification')->get();
        
        $this->info("=== ALL USERS VERIFICATION STATUS ===");
        
        $headers = ['ID', 'Name', 'Email', 'Level', 'Phone', 'Bio', 'Address', 'Status'];
        $rows = [];

        foreach ($users as $user) {
            $verification = $user->verification;
            $rows[] = [
                $user->id,
                $user->name,
                $user->email,
                $user->user_level,
                $verification && $verification->phone_verified ? '✓' : '✗',
                $verification && $verification->biometric_verified ? '✓' : '✗',
                $verification && $verification->address_verified ? '✓' : '✗',
                $verification ? $verification->verification_status : 'None'
            ];
        }

        $this->table($headers, $rows);
    }

    private function upgradeUser($userId)
    {
        $user = User::find($userId);
        if (!$user) {
            $this->error("User with ID {$userId} not found.");
            return;
        }

        $targetLevel = $this->option('level');
        if (!$targetLevel) {
            $this->error("Please specify target level with --level option");
            return;
        }

        $levels = ['starter', 'intermediate', 'advanced', 'trusted_merchant'];
        if (!in_array($targetLevel, $levels)) {
            $this->error("Invalid level. Available levels: " . implode(', ', $levels));
            return;
        }

        $user->update(['user_level' => $targetLevel]);
        $this->info("User {$user->name} upgraded to {$targetLevel} level.");
    }

    private function downgradeUser($userId)
    {
        $user = User::find($userId);
        if (!$user) {
            $this->error("User with ID {$userId} not found.");
            return;
        }

        $targetLevel = $this->option('level');
        if (!$targetLevel) {
            $this->error("Please specify target level with --level option");
            return;
        }

        $levels = ['starter', 'intermediate', 'advanced', 'trusted_merchant'];
        if (!in_array($targetLevel, $levels)) {
            $this->error("Invalid level. Available levels: " . implode(', ', $levels));
            return;
        }

        $user->update(['user_level' => $targetLevel]);
        $this->info("User {$user->name} downgraded to {$targetLevel} level.");
    }

    private function approveVerification($userId)
    {
        $user = User::with('verification')->find($userId);
        if (!$user) {
            $this->error("User with ID {$userId} not found.");
            return;
        }

        if (!$user->verification) {
            $this->error("User has no verification record.");
            return;
        }

        $user->verification->update([
            'verification_status' => 'approved',
            'admin_comment' => 'Approved via command line on ' . now()->format('Y-m-d H:i:s')
        ]);

        // Update user level
        $user->verification->updateUserLevel();

        $this->info("Verification approved for user {$user->name}.");
    }

    private function rejectVerification($userId)
    {
        $user = User::with('verification')->find($userId);
        if (!$user) {
            $this->error("User with ID {$userId} not found.");
            return;
        }

        if (!$user->verification) {
            $this->error("User has no verification record.");
            return;
        }

        $user->verification->update([
            'verification_status' => 'rejected',
            'admin_comment' => 'Rejected via command line on ' . now()->format('Y-m-d H:i:s')
        ]);

        // Update user level
        $user->verification->updateUserLevel();

        $this->info("Verification rejected for user {$user->name}.");
    }

    private function showHelp()
    {
        $this->line("Available actions:");
        $this->line("  status [user_id]     - Show verification status (all users or specific user)");
        $this->line("  upgrade user_id --level=level - Upgrade user to specified level");
        $this->line("  downgrade user_id --level=level - Downgrade user to specified level");
        $this->line("  approve user_id      - Approve user verification");
        $this->line("  reject user_id       - Reject user verification");
        $this->line("  list                 - List all users verification status");
        $this->line("");
        $this->line("Available levels: starter, intermediate, advanced, trusted_merchant");
    }
} 