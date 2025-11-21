<?php

namespace App\Notifications\Channels;

use App\Models\FcmToken;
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
        $tokens = $notifiable->fcmTokens()
            ->active()
            ->pluck('token')
            ->unique()
            ->values()
            ->toArray();

        if (empty($tokens)) {
            return;
        }

        $factory = (new Factory)->withServiceAccount(storage_path('app/private/safepocket-95a03-f8a090099210.json'));

        $messaging = $factory->createMessaging();

        foreach ($tokens as $token) {
            $message = [
                'notification' => [
                    'title' => $payload['title'],
                    'body'  => $payload['body'],
                ],
                'token'        => $token,
                'data'         => [
                    'link' => $payload['data']['link'] ?? null,
                ],
                'webpush'      => [
                    'fcm_options' => [
                        'link' => $payload['data']['link'] ?? null,
                    ],
                ],
            ];

            try {

                $messaging->send($message);

                Log::info('send message success : ' . json_encode($message));
            } catch (\Kreait\Firebase\Exception\Messaging\NotFound $e) {
//
//                // DeActive Invalid Token's
                FcmToken::query()->where('token', $token)->first()->update([
                    'is_active' => false
                ]);
                Log::info('deActive token : ' . $token);
            } catch (\Throwable $e) {
                Log::error("Error During Send FCM Notification : " . $e->getMessage());
            }
        }
    }
}
