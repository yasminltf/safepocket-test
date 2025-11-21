<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class FirebaseService
{
    private $projectId;
    private $serviceAccountPath;
    private $accessToken;
    private $tokenExpiry;

    public function __construct()
    {
        $this->projectId = config('services.firebase.project_id', 'safepocket-95a03');
        $this->serviceAccountPath = config('services.firebase.service_account_path');
        $this->accessToken = null;
        $this->tokenExpiry = null;
    }

    /**
     * Get access token for Firebase V1 API
     */
    private function getAccessToken()
    {
        // Check if we have a valid token
        if ($this->accessToken && $this->tokenExpiry && time() < $this->tokenExpiry) {
            return $this->accessToken;
        }

        // Get service account credentials
        $serviceAccount = $this->getServiceAccountCredentials();
        if (!$serviceAccount) {
            throw new \Exception('Service account credentials not found');
        }

        // Create JWT token
        $jwt = $this->createJWT($serviceAccount);
        
        // Exchange JWT for access token
        $response = Http::post('https://oauth2.googleapis.com/token', [
            'grant_type' => 'urn:ietf:params:oauth:grant-type:jwt-bearer',
            'assertion' => $jwt,
        ]);

        if (!$response->successful()) {
            throw new \Exception('Failed to get access token: ' . $response->body());
        }

        $data = $response->json();
        $this->accessToken = $data['access_token'];
        $this->tokenExpiry = time() + $data['expires_in'] - 60; // Subtract 60 seconds for safety

        return $this->accessToken;
    }

    /**
     * Get service account credentials
     */
    private function getServiceAccountCredentials()
    {
        // Try to get from environment variable first
        $serviceAccountJson = config('services.firebase.service_account_json');
        if ($serviceAccountJson) {
            // Handle escaped JSON from environment variable
            $decodedJson = json_decode($serviceAccountJson, true);
            if ($decodedJson === null) {
                // Try with stripslashes if JSON decode failed
                $decodedJson = json_decode(stripslashes($serviceAccountJson), true);
            }
            return $decodedJson;
        }

        // Try to get from file path
        $serviceAccountPath = config('services.firebase.service_account_path');
        if ($serviceAccountPath && file_exists($serviceAccountPath)) {
            return json_decode(file_get_contents($serviceAccountPath), true);
        }

        // Try to get from storage
        $serviceAccountPath = config('services.firebase.service_account_storage_path');
        if ($serviceAccountPath && Storage::exists($serviceAccountPath)) {
            return json_decode(Storage::get($serviceAccountPath), true);
        }

        return null;
    }

    /**
     * Create JWT token for service account
     */
    private function createJWT($serviceAccount)
    {
        $header = [
            'alg' => 'RS256',
            'typ' => 'JWT'
        ];

        $now = time();
        $payload = [
            'iss' => $serviceAccount['client_email'],
            'scope' => 'https://www.googleapis.com/auth/firebase.messaging',
            'aud' => 'https://oauth2.googleapis.com/token',
            'exp' => $now + 3600,
            'iat' => $now
        ];

        $headerEncoded = $this->base64UrlEncode(json_encode($header));
        $payloadEncoded = $this->base64UrlEncode(json_encode($payload));
        
        $signature = '';
        openssl_sign(
            $headerEncoded . '.' . $payloadEncoded,
            $signature,
            $serviceAccount['private_key'],
            'SHA256'
        );
        
        $signatureEncoded = $this->base64UrlEncode($signature);
        
        return $headerEncoded . '.' . $payloadEncoded . '.' . $signatureEncoded;
    }

    /**
     * Base64 URL encode
     */
    private function base64UrlEncode($data)
    {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }

    /**
     * Send push notification to a single user
     */
    public function sendToUser($user, $title, $body, $data = [], $actions = [])
    {
        // Get only the most recent active token per device type to prevent duplicates
        $tokens = $user->activeFcmTokens()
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
        
        if (empty($tokens)) {
            Log::info('No active FCM tokens found for user: ' . $user->id);
            return false;
        }

        return $this->sendToTokens($tokens, $title, $body, $data, $actions);
    }

    /**
     * Send push notification to multiple users
     */
    public function sendToUsers($users, $title, $body, $data = [], $actions = [])
    {
        $tokens = [];
        foreach ($users as $user) {
            // Get only the most recent active token per device type to prevent duplicates
            $userTokens = $user->activeFcmTokens()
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
            $tokens = array_merge($tokens, $userTokens);
        }

        $tokens = array_values(array_unique($tokens));

        if (empty($tokens)) {
            Log::info('No active FCM tokens found for users');
            return false;
        }

        return $this->sendToTokens($tokens, $title, $body, $data, $actions);
    }

    /**
     * Send push notification to specific tokens using Firebase V1 API
     */
    public function sendToTokens($tokens, $title, $body, $data = [], $actions = [])
    {
        if (empty($tokens)) {
            return false;
        }

        try {
            $accessToken = $this->getAccessToken();
            
            $successCount = 0;
            $failureCount = 0;
            $failedTokens = [];

            // Send to each token individually (V1 API limitation)
            foreach ($tokens as $token) {
                $payload = [
                    'message' => [
                        'token' => $token,
                        'notification' => [
                            'title' => $title,
                            'body' => $body,
                        ],
                        'android' => [
                            'notification' => [
                                'icon' => '/images/icons/icon-192x192.png',
                                'color' => '#22D15E',
                                'click_action' => '/notifications',
                            ]
                        ],
                        'webpush' => [
                            'notification' => [
                                'icon' => '/images/icons/icon-192x192.png',
                                'badge' => '/images/icons/icon-72x72.png',
                                'click_action' => '/notifications',
                                'require_interaction' => true,
                                'vibrate' => [200, 100, 200],
                                'timestamp' => time() * 1000,
                                'tag' => 'safepocket-notification',
                                'renotify' => true,
                            ],
                            'headers' => [
                                'Urgency' => 'high',
                                'TTL' => '86400'
                            ],
                            'fcm_options' => [
                                'link' => '/notifications'
                            ]
                        ],
                        'data' => array_merge($data, [
                            'actions' => json_encode($actions),
                            'click_action' => '/notifications',
                        ]),
                    ]
                ];

                $response = Http::withHeaders([
                    'Authorization' => 'Bearer ' . $accessToken,
                    'Content-Type' => 'application/json',
                ])->post("https://fcm.googleapis.com/v1/projects/{$this->projectId}/messages:send", $payload);

                if ($response->successful()) {
                    $successCount++;
                } else {
                    $failureCount++;
                    $failedTokens[] = $token;
                    
                    // Log detailed error information
                    $errorData = $response->json();
                    Log::error('FCM notification failed', [
                        'status' => $response->status(),
                        'body' => $response->body(),
                        'error_data' => $errorData,
                        'token' => substr($token, 0, 50) . '...'
                    ]);
                    
                    // Check if token is invalid
                    if (isset($errorData['error']['status']) && $errorData['error']['status'] === 'INVALID_ARGUMENT') {
                        // Deactivate invalid token
                        \App\Models\FcmToken::where('token', $token)
                            ->update(['is_active' => false]);
                        
                        Log::info('Deactivated invalid FCM token', ['token' => substr($token, 0, 50) . '...']);
                    }
                }
            }

            $result = [
                'success' => $successCount,
                'failure' => $failureCount,
                'total' => count($tokens)
            ];

            Log::info('FCM notification sent via V1 API', $result);

            return $result;

        } catch (\Exception $e) {
            Log::error('FCM notification exception (V1 API)', [
                'message' => $e->getMessage(),
                'tokens' => count($tokens)
            ]);
            return false;
        }
    }

    /**
     * Send notification with custom actions
     */
    public function sendWithActions($user, $title, $body, $actions = [], $data = [])
    {
        $notificationData = array_merge($data, [
            'actions' => json_encode($actions),
            'click_action' => '/notifications',
        ]);

        return $this->sendToUser($user, $title, $body, $notificationData, $actions);
    }
} 