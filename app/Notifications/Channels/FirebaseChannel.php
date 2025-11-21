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

        Log::info('FirebaseChannel::send called', [
            'user_id' => $notifiable->id,
            'notification_title' => method_exists($notification, 'toFirebase') ? ($notification->toFirebase($notifiable)['title'] ?? 'unknown') : 'unknown',
        ]);

        $payload = $notification->toFirebase($notifiable);

        // Get only the most recent active token per device type to prevent duplicates
        // This handles cases where multiple active tokens exist for the same device type
        $tokens = $notifiable->fcmTokens()
            ->active()
            ->orderByDesc('last_used_at')
            ->orderByDesc('id') // Secondary sort for consistency
            ->get()
            ->groupBy('device_type')
            ->map(function ($deviceTokens) {
                // Return the first token (most recent due to ordering)
                return $deviceTokens->first()->token;
            })
            ->values()
            ->toArray();

        Log::info('FirebaseChannel::send - Tokens selected', [
            'user_id' => $notifiable->id,
            'tokens_count' => count($tokens),
            'tokens' => array_map(fn($t) => substr($t, 0, 30) . '...', $tokens),
        ]);

        if (empty($tokens)) {
            Log::info('FirebaseChannel::send - No tokens found, returning early');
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
