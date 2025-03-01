<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class BrevoMailService
{
    protected $apiKey;
    protected $senderName;
    protected $senderEmail;
    protected $apiUrl = 'https://api.brevo.com/v3/smtp/email';

    public function __construct()
    {
        $this->apiKey = config('services.brevo.key');
        $this->senderName = config('services.brevo.sender_name');
        $this->senderEmail = config('services.brevo.sender_email');
    }

    /**
     * Send a verification email to the user.
     *
     * @param string $email
     * @param string $name
     * @param string $verificationUrl
     * @return array
     */
    public function sendVerificationEmail(string $email, string $name, string $verificationUrl): array
    {
        try {
            $response = Http::withHeaders([
                'accept' => 'application/json',
                'api-key' => $this->apiKey,
                'content-type' => 'application/json',
            ])->post($this->apiUrl, [
                'sender' => [
                    'name' => $this->senderName,
                    'email' => $this->senderEmail,
                ],
                'to' => [
                    [
                        'email' => $email,
                        'name' => $name,
                    ],
                ],
                'subject' => 'Verify Your SafePocket Account',
                'htmlContent' => $this->getVerificationEmailContent($name, $verificationUrl),
            ]);

            if ($response->successful()) {
                Log::info('Email sent successfully', [
                    'message_id' => $response->json('messageId'),
                ]);
                return [
                    'success' => true,
                    'message_id' => $response->json('messageId'),
                ];
            }

            Log::error('Brevo API error', [
                'status' => $response->status(),
                'response' => $response->json(),
            ]);

            return [
                'success' => false,
                'error' => 'Failed to send email: ' . $response->json('message', 'Unknown error'),
            ];
        } catch (\Exception $e) {
            Log::error('Brevo API exception', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return [
                'success' => false,
                'error' => 'Exception: ' . $e->getMessage(),
            ];
        }
    }

    /**
     * Generate the HTML content for the verification email.
     *
     * @param string $name
     * @param string $verificationUrl
     * @return string
     */
    protected function getVerificationEmailContent(string $name, string $verificationUrl): string
    {
        // This is a simplified version. In a real application, you would use a view template.
        return view('emails.signup-verification', [
            'name' => $name,
            'verificationUrl' => $verificationUrl,
        ])->render();
    }
} 