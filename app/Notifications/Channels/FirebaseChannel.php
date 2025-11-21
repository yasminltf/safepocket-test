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
        $traceId = uniqid('fcm_', true);
        
        Log::info("FirebaseChannel::send START", [
            'trace_id' => $traceId,
            'user_id' => $notifiable->id,
            'notification_class' => get_class($notification),
        ]);

        if (!method_exists($notification, 'toFirebase')) {
            Log::info("FirebaseChannel::send - No toFirebase method, returning", ['trace_id' => $traceId]);
            return;
        }

        $payload = $notification->toFirebase($notifiable);

        // Get all active tokens first to log them
        $allActiveTokens = $notifiable->fcmTokens()
            ->active()
            ->orderByDesc('last_used_at')
            ->get();

        Log::info("FirebaseChannel::send - All active tokens", [
            'trace_id' => $traceId,
            'user_id' => $notifiable->id,
            'total_tokens' => $allActiveTokens->count(),
            'tokens' => $allActiveTokens->map(fn($t) => [
                'id' => $t->id,
                'device_type' => $t->device_type,
                'token_preview' => substr($t->token, 0, 30) . '...',
                'last_used_at' => $t->last_used_at?->toDateTimeString(),
            ])->toArray(),
        ]);

        // Get only the most recent active token per device type to prevent duplicates
        // This handles cases where multiple active tokens exist for the same device type
        $tokens = $allActiveTokens
            ->unique('device_type')
            ->pluck('token')
            ->values()
            ->toArray();

        Log::info("FirebaseChannel::send - Selected tokens after unique", [
            'trace_id' => $traceId,
            'user_id' => $notifiable->id,
            'tokens_count' => count($tokens),
            'tokens_preview' => array_map(fn($t) => substr($t, 0, 30) . '...', $tokens),
        ]);

        if (empty($tokens)) {
            Log::info("FirebaseChannel::send - No tokens, returning", ['trace_id' => $traceId]);
            return;
        }

        $factory = (new Factory)->withServiceAccount(storage_path('app/private/safepocket-95a03-f8a090099210.json'));

        $messaging = $factory->createMessaging();

        foreach ($tokens as $index => $token) {
            Log::info("FirebaseChannel::send - Sending to token", [
                'trace_id' => $traceId,
                'user_id' => $notifiable->id,
                'token_index' => $index + 1,
                'total_tokens' => count($tokens),
                'token_preview' => substr($token, 0, 30) . '...',
            ]);

            // Send both notification and data fields
            // The notification field ensures onBackgroundMessage is triggered
            // We'll use a unique tag to prevent duplicates in the service worker
            $uniqueTag = 'safepocket-' . $notifiable->id . '-' . time();
            
            $message = [
                'token' => $token,
                'notification' => [
                    'title' => $payload['title'],
                    'body'  => $payload['body'],
                ],
                'data' => [
                    'title' => $payload['title'],
                    'body'  => $payload['body'],
                    'link'  => $payload['data']['link'] ?? null,
                    'tag'   => $uniqueTag, // Unique tag to prevent duplicates
                ],
                'webpush' => [
                    'fcm_options' => [
                        'link' => $payload['data']['link'] ?? null,
                    ],
                    'notification' => [
                        'tag' => $uniqueTag, // Use same tag to replace previous notifications
                    ],
                ],
            ];

            try {

                $messaging->send($message);

                Log::info('send message success', [
                    'trace_id' => $traceId,
                    'user_id' => $notifiable->id,
                    'token_index' => $index + 1,
                    'message' => $message,
                ]);
            } catch (\Kreait\Firebase\Exception\Messaging\NotFound $e) {
//
//                // DeActive Invalid Token's
                FcmToken::query()->where('token', $token)->first()->update([
                    'is_active' => false
                ]);
                Log::info('deActive token', [
                    'trace_id' => $traceId,
                    'token' => substr($token, 0, 30) . '...',
                ]);
            } catch (\Throwable $e) {
                Log::error("Error During Send FCM Notification", [
                    'trace_id' => $traceId,
                    'user_id' => $notifiable->id,
                    'error' => $e->getMessage(),
                ]);
            }
        }

        Log::info("FirebaseChannel::send END", [
            'trace_id' => $traceId,
            'user_id' => $notifiable->id,
            'tokens_sent' => count($tokens),
        ]);
    }
}
