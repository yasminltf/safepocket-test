<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use App\Services\FirebaseService;

class SendTestPushNotification extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'push:test {user_id?} {--title=Test Notification} {--message=This is a test push notification}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send a test push notification to a user';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $userId = $this->argument('user_id');
        $title = $this->option('title');
        $message = $this->option('message');

        if (!$userId) {
            $userId = $this->ask('Enter user ID to send notification to:');
        }

        $user = User::find($userId);
        if (!$user) {
            $this->error("User with ID {$userId} not found!");
            return 1;
        }

        $this->info("Sending test notification to user: {$user->name} (ID: {$user->id})");

        // Check if user has FCM tokens
        $tokens = $user->activeFcmTokens();
        if ($tokens->count() === 0) {
            $this->warn("User has no active FCM tokens. They need to enable push notifications in the app first.");
            return 1;
        }

        $this->info("Found {$tokens->count()} active FCM token(s) for user");

        try {
            $firebaseService = app(FirebaseService::class);
            $result = $firebaseService->sendToUser(
                $user,
                $title,
                $message,
                [
                    'notification_id' => 'test-' . time(),
                    'type' => 'test',
                    'url' => '/notifications'
                ],
                [
                    [
                        'action' => 'view',
                        'title' => 'View'
                    ]
                ]
            );

            if ($result) {
                $this->info('✅ Test push notification sent successfully!');
                $this->info("Success: {$result['success']} | Failure: {$result['failure']}");
            } else {
                $this->error('❌ Failed to send push notification');
            }
        } catch (\Exception $e) {
            $this->error("❌ Error sending push notification: {$e->getMessage()}");
            return 1;
        }

        return 0;
    }
}
