<?php

namespace App\Console\Commands;

use App\Models\FcmToken;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class CleanupDuplicateFcmTokens extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'fcm-tokens:cleanup-duplicates {--user-id= : Clean up tokens for a specific user only}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Deactivate duplicate FCM tokens, keeping only the most recent token per device type per user';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $userId = $this->option('user-id');

        $query = User::query();
        if ($userId) {
            $query->where('id', $userId);
        }

        $users = $query->get();
        $totalDeactivated = 0;

        $this->info("Processing {$users->count()} user(s)...");

        foreach ($users as $user) {
            $deactivated = $this->cleanupUserTokens($user);
            $totalDeactivated += $deactivated;

            if ($deactivated > 0) {
                $this->line("User {$user->id}: Deactivated {$deactivated} duplicate token(s)");
            }
        }

        $this->info("Cleanup complete! Total tokens deactivated: {$totalDeactivated}");

        return Command::SUCCESS;
    }

    /**
     * Clean up duplicate tokens for a specific user
     */
    private function cleanupUserTokens(User $user): int
    {
        $deactivated = 0;

        // Get all active tokens grouped by device type
        $tokensByDeviceType = $user->fcmTokens()
            ->active()
            ->orderByDesc('last_used_at')
            ->get()
            ->groupBy('device_type');

        foreach ($tokensByDeviceType as $deviceType => $tokens) {
            if ($tokens->count() <= 1) {
                continue; // No duplicates for this device type
            }

            // Keep the first (most recent) token, deactivate the rest
            $tokensToDeactivate = $tokens->skip(1);

            foreach ($tokensToDeactivate as $token) {
                $token->update(['is_active' => false]);
                $deactivated++;
            }
        }

        return $deactivated;
    }
}
