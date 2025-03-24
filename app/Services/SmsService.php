<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;

class SmsService
{
    protected $apiUrl;
    protected $apiToken;
    protected $sender;
    protected $testMode;

    /**
     * Create a new SmsService instance.
     */
    public function __construct()
    {
        $this->apiUrl = config('services.messenger.url', 'https://api.messenger.ee/api');
        $this->apiToken = config('services.messenger.api_token');
        $this->sender = config('services.messenger.sender', 'SafePocket');
        $this->testMode = config('app.env') !== 'production' && config('services.messenger.test_mode', true);
    }

    /**
     * Send an SMS message.
     *
     * @param string $phoneNumber The receiver's phone number
     * @param string $message The message to send
     * @return array Result information with success flag and message
     */
    public function sendSms(string $phoneNumber, string $message): array
    {
        // In test mode, just log the message and return success
        if ($this->testMode) {
            Log::info("TEST MODE SMS to {$phoneNumber}: {$message}");
            return [
                'success' => true,
                'message' => 'SMS sent successfully (TEST MODE)',
                'response' => 'Test mode enabled, no actual SMS sent'
            ];
        }
        
        try {
            $curl = curl_init();
            
            curl_setopt_array($curl, [
                CURLOPT_HTTPHEADER => [
                    'Accept:application/json',
                ],
                CURLOPT_RETURNTRANSFER => 1,
                CURLOPT_URL => $this->apiUrl,
                CURLOPT_POST => 1,
                CURLOPT_POSTFIELDS => [
                    'api_token' => $this->apiToken,
                    'smstext' => $message,
                    'receiver' => $phoneNumber,
                    'sender' => $this->sender
                ]
            ]);
            
            $response = curl_exec($curl);
            $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
            curl_close($curl);
            
            // Check if the API call was successful
            if ($httpCode !== 200) {
                Log::error('SMS API Error: ' . $response);
                return [
                    'success' => false,
                    'message' => 'Failed to send SMS. API returned status code: ' . $httpCode,
                    'response' => $response
                ];
            }
            
            return [
                'success' => true,
                'message' => 'SMS sent successfully',
                'response' => $response
            ];
        } catch (\Exception $e) {
            Log::error('SMS API Exception: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Exception when sending SMS: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Send a verification code SMS.
     *
     * @param string $phoneNumber The receiver's phone number
     * @param string $code The verification code
     * @return array Result information with success flag and message
     */
    public function sendVerificationCode(string $phoneNumber, string $code): array
    {
        $message = "Your SafePocket verification code is: {$code}. Valid for 10 minutes.";
        return $this->sendSms($phoneNumber, $message);
    }
} 