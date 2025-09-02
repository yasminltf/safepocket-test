<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;

class ResetUserTours extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'tour:reset {--user-id= : Reset tours for specific user ID} {--all : Reset tours for all users} {--tour= : Reset specific tour name}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Reset user onboarding tours';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $userId = $this->option('user-id');
        $all = $this->option('all');
        $tourName = $this->option('tour');

        if (!$userId && !$all) {
            $this->error('Please specify either --user-id or --all option');
            return 1;
        }

        if ($all) {
            if ($tourName) {
                // Reset specific tour for all users
                $users = User::whereNotNull('completed_tours')->get();
                $count = 0;
                
                foreach ($users as $user) {
                    $completedTours = $user->completed_tours ?? [];
                    if (in_array($tourName, $completedTours)) {
                        $user->resetTour($tourName);
                        $count++;
                    }
                }
                
                $this->info("Reset tour '{$tourName}' for {$count} users");
            } else {
                // Reset all tours for all users
                $count = User::whereNotNull('completed_tours')->count();
                User::whereNotNull('completed_tours')->update(['completed_tours' => []]);
                $this->info("Reset all tours for {$count} users");
            }
        } else {
            // Reset tours for specific user
            $user = User::find($userId);
            
            if (!$user) {
                $this->error("User with ID {$userId} not found");
                return 1;
            }

            if ($tourName) {
                $user->resetTour($tourName);
                $this->info("Reset tour '{$tourName}' for user {$user->email}");
            } else {
                $user->resetAllTours();
                $this->info("Reset all tours for user {$user->email}");
            }
        }

        return 0;
    }
}
