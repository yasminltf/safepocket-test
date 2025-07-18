<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Services\FirebaseService;
use Illuminate\Console\Command;

class SendTestFirebaseNotification extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'firebase:send-test-notification 
                            {--user-id= : Send to specific user ID}
                            {--all : Send to all users with FCM tokens}
                            {--title=Test Notification : Notification title}
                            {--body=This is a test notification from SafePocket : Notification body}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send a test Firebase push notification';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $firebaseService = new FirebaseService();
        $title = $this->option('title');
        $body = $this->option('body');

        if ($this->option('user-id')) {
            $userId = $this->option('user-id');
            $user = User::find($userId);
            
            if (!$user) {
                $this->error("User with ID {$userId} not found.");
                return 1;
            }

            $this->info("Sending test notification to user {$user->name} (ID: {$user->id})...");
            $result = $firebaseService->sendToUser($user, $title, $body);
            
            if ($result) {
                $this->info("✅ Notification sent successfully!");
                $this->table(
                    ['Metric', 'Count'],
                    [
                        ['Success', $result['success']],
                        ['Failure', $result['failure']],
                        ['Total', $result['total']]
                    ]
                );
            } else {
                $this->error("❌ Failed to send notification.");
                return 1;
            }

        } elseif ($this->option('all')) {
            $users = User::whereHas('fcmTokens')->get();
            
            if ($users->isEmpty()) {
                $this->warn("No users with FCM tokens found.");
                return 0;
            }

            $this->info("Sending test notification to {$users->count()} users...");
            $result = $firebaseService->sendToUsers($users, $title, $body);
            
            if ($result) {
                $this->info("✅ Notifications sent successfully!");
                $this->table(
                    ['Metric', 'Count'],
                    [
                        ['Success', $result['success']],
                        ['Failure', $result['failure']],
                        ['Total', $result['total']]
                    ]
                );
            } else {
                $this->error("❌ Failed to send notifications.");
                return 1;
            }

        } else {
            $this->error("Please specify either --user-id or --all option.");
            $this->info("Usage examples:");
            $this->info("  php artisan firebase:send-test-notification --user-id=3");
            $this->info("  php artisan firebase:send-test-notification --all");
            $this->info("  php artisan firebase:send-test-notification --user-id=3 --title='Custom Title' --body='Custom message'");
            return 1;
        }

        return 0;
    }
} 