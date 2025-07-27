<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Models\UserDevice;
use Illuminate\Console\Command;

class CleanupDuplicateDevices extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'devices:cleanup-duplicates {--user-id= : Clean up duplicates for specific user ID}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Clean up duplicate devices for all users or a specific user';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $userId = $this->option('user-id');
        
        if ($userId) {
            $user = User::find($userId);
            if (!$user) {
                $this->error("User with ID {$userId} not found.");
                return 1;
            }
            $this->cleanupUserDevices($user);
        } else {
            $this->cleanupAllUsersDevices();
        }

        $this->info('Duplicate devices cleanup completed successfully!');
        return 0;
    }

    /**
     * Clean up duplicate devices for all users
     */
    private function cleanupAllUsersDevices(): void
    {
        $users = User::all();
        $this->info("Cleaning up duplicate devices for {$users->count()} users...");

        $progressBar = $this->output->createProgressBar($users->count());
        $progressBar->start();

        foreach ($users as $user) {
            $this->cleanupUserDevices($user);
            $progressBar->advance();
        }

        $progressBar->finish();
        $this->newLine();
    }

    /**
     * Clean up duplicate devices for a specific user
     */
    private function cleanupUserDevices(User $user): void
    {
        // Get all active devices for the user
        $devices = UserDevice::where('user_id', $user->id)
            ->active()
            ->get();

        if ($devices->isEmpty()) {
            return;
        }

        $duplicatesFound = 0;

        // Group devices by user agent and IP address
        $deviceGroups = $devices->groupBy(function ($device) {
            return $device->user_agent . '|' . $device->ip_address;
        });

        foreach ($deviceGroups as $groupKey => $groupDevices) {
            if ($groupDevices->count() > 1) {
                // Keep the most recent device and mark others as inactive
                $latestDevice = $groupDevices->sortByDesc('last_activity')->first();
                $duplicates = $groupDevices->where('id', '!=', $latestDevice->id);
                
                foreach ($duplicates as $duplicate) {
                    $duplicate->update(['is_active' => false]);
                    $duplicatesFound++;
                }
            }
        }

        // Also clean up devices with duplicate session IDs
        $sessionGroups = $devices->groupBy('session_id');
        foreach ($sessionGroups as $sessionId => $sessionDevices) {
            if ($sessionDevices->count() > 1) {
                // Keep the most recent device and mark others as inactive
                $latestDevice = $sessionDevices->sortByDesc('last_activity')->first();
                $duplicates = $sessionDevices->where('id', '!=', $latestDevice->id);
                
                foreach ($duplicates as $duplicate) {
                    $duplicate->update(['is_active' => false]);
                    $duplicatesFound++;
                }
            }
        }

        if ($duplicatesFound > 0) {
            $this->line("User {$user->id} ({$user->email}): Cleaned up {$duplicatesFound} duplicate devices");
        }
    }
}
