<?php

namespace App\Notifications\Channels;

use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Log;
use Kreait\Firebase\Factory;

class FirebaseChannel
{
    public function send($notifiable, Notification $notification)
    {
        if (!method_exists($notification, 'toFirebase')) {
            return;
        }

        $payload = $notification->toFirebase($notifiable);

        //Catch All Active Token's
        $tokens = $notifiable->fcmTokens()->active()->pluck('token')->toArray();

        if (empty($tokens)) {
            return;
        }

        $factory = (new Factory)->withServiceAccount(storage_path('app/private/safepocket-95a03-f8a090099210.json'));

        $messaging = $factory->createMessaging();

        foreach ($tokens as $token) {
            $message = [
                'notification' => [
                    'title' => $payload['title'],
                    'body'  => $payload['body']
                ],
                'token'        => $token,
            ];
            try {

                $messaging->send($message);
            } catch (\Throwable $e) {

                Log::error("Error During Send FCM Notification : " . $e->getMessage());
            }
        }
    }
}
