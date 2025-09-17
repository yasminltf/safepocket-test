<?php

namespace App\Services;

use Exception;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Carbon\Carbon;

class EveryPayService
{
    protected $baseUrl;
    protected $username;
    protected $password;
    protected $accountName;
    protected $isTestMode;

    public function __construct()
    {
        $this->baseUrl = config('services.everypay.base_url', 'https://igw-demo.every-pay.com/api/v4');
        $this->username = config('services.everypay.username');
        $this->password = config('services.everypay.password');
        $this->accountName = config('services.everypay.account_name', 'EUR3D1');
        $this->isTestMode = config('services.everypay.test_mode', true);
    }

    /**
     * Initiate a CIT (Customer Initiated Transaction) payment
     *
     * @param array $data
     * @return array
     */
    public function initiateCITPayment(array $data)
    {
        try {
            $payload = $this->buildCITPayload($data);

            $response = Http::withBasicAuth($this->username, $this->password)
                ->withHeaders([
                    'Content-Type' => 'application/json',
                ])
                ->post($this->baseUrl . '/payments/cit', $payload);

            if ($response->successful()) {
                $responseData = $response->json();

                Log::info('EveryPay CIT payment initiated successfully', [
                    'payment_reference' => $responseData['payment_reference'],
                    'order_reference' => $responseData['order_reference'],
                    'amount' => $responseData['initial_amount']
                ]);

                $paymentLink = $this->completePayment($responseData);

                if (is_array($paymentLink))
                {
                    return [
                        'success' => false,
                        'error' => $paymentLink['error'],
                        'status' => $paymentLink['status']
                    ];
                }

                else
                {
                    return [
                        'success' => true,
                        'data' => $responseData,
                        'redirect_url' => $paymentLink
                    ];
                }
            }

            Log::error('EveryPay CIT payment failed', [
                'status' => $response->status(),
                'response' => $response->json(),
                'payload' => $payload
            ]);

            return [
                'success' => false,
                'error' => $response->json()['message'] ?? 'Payment initiation failed',
                'status' => $response->status()
            ];

        } catch (\Exception $e) {
            Log::error('EveryPay CIT payment exception', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return [
                'success' => false,
                'error' => 'Payment service temporarily unavailable',
                'exception' => $e->getMessage()
            ];
        }
    }

    /**
     * Build the payload for CIT payment
     *
     * @param array $data
     * @return array
     */
    protected function buildCITPayload(array $data)
    {
        $user = Auth::user();

        return [
            'account_name' => $this->accountName,
            'nonce' => $this->generateNonce(),
            'timestamp' => Carbon::now()->toISOString(),
            'order_reference' => $data['order_reference'] ?? $this->generateOrderReference(),
            'email' => $user->email,
            'phone_number' => [
                'country_code' => $this->getCountryCode($user->phone ?? ''),
                'number' => $this->getPhoneNumber($user->phone ?? '')
            ],
            'customer_ip' => request()->ip(),
            'customer_url' => config('app.url') . '/wallet/deposit/everypay/callback',
            'locale' => app()->getLocale(),
            'api_username' => $this->username,
            'billing_city' => $user->city ?? '',
            'billing_country' => $user->country ?? 'EE',
            'billing_line1' => $user->address ?? '',
            'billing_postcode' => $user->postal_code ?? '',
            'token_agreement' => 'unscheduled',
            'amount' => (float) $data['amount'],
            'integration_details' => [
                'integration' => 'Custom',
                'software' => 'SafePocket',
                'version' => '1.0'
            ]
        ];
    }

    /**
     * Generate a unique nonce for the request
     *
     * @return string
     */
    protected function generateNonce()
    {
        return Str::random(16);
    }

    /**
     * Generate a unique order reference
     *
     * @return string
     */
    protected function generateOrderReference()
    {
        return 'SP-DEP' . time() . '-' . Str::random(8);
    }

    /**
     * Extract country code from phone number
     *
     * @param string $phone
     * @return int
     */
    protected function getCountryCode(string $phone)
    {
        // Default to Estonia (+372) if no phone or can't determine
        if (empty($phone)) {
            return 372;
        }

        // Remove any non-digit characters
        $phone = preg_replace('/[^0-9]/', '', $phone);

        // Check for common country codes
        if (Str::startsWith($phone, '372')) {
            return 372; // Estonia
        } elseif (Str::startsWith($phone, '7')) {
            return 7; // Russia
        } elseif (Str::startsWith($phone, '1')) {
            return 1; // US/Canada
        }

        return 372; // Default to Estonia
    }

    /**
     * Extract phone number without country code
     *
     * @param string $phone
     * @return string
     */
    protected function getPhoneNumber(string $phone)
    {
        if (empty($phone)) {
            return '0000000';
        }

        // Remove any non-digit characters
        $phone = preg_replace('/[^0-9]/', '', $phone);

        // Remove country code if present
        if (Str::startsWith($phone, '372')) {
            return substr($phone, 3);
        } elseif (Str::startsWith($phone, '7')) {
            return substr($phone, 1);
        } elseif (Str::startsWith($phone, '1')) {
            return substr($phone, 1);
        }

        return $phone;
    }

    /**
     * Build redirect URL for payment completion
     *
     * @param string $paymentReference
     * @return string
     */
    protected function buildRedirectUrl(string $paymentReference)
    {
        return route('wallet.deposit.everypay.success', ['payment_reference' => $paymentReference]);
    }

    /**
     * Get payment status
     *
     * @param string $paymentReference
     * @return array
     */
    public function getPaymentStatus(string $paymentReference): array
    {
        try {
            $response = Http::withBasicAuth($this->username, $this->password)
                ->get($this->baseUrl . '/payments/' . $paymentReference,
                    [
                        'api_username' => $this->username
                    ]
                );

            if ($response->successful())
            {
                return [
                    'success' => true,
                    'data' => $response->json()
                ];
            }

            Log::error('failed to get payment status for '. $paymentReference.' ', $response->json());

            return [
                'success' => false,
                'error' => 'Failed to get payment status',
                'status' => $response->status()
            ];

        } catch (\Exception $e) {
            Log::error('EveryPay get payment status exception', [
                'payment_reference' => $paymentReference,
                'error' => $e->getMessage()
            ]);

            return [
                'success' => false,
                'error' => 'Service temporarily unavailable'
            ];
        }
    }

    /**
     * Process callback notification
     *
     * @param array $callbackData
     * @return array
     */
    public function processCallback(array $callbackData)
    {
        try {
            $paymentReference = $callbackData['payment_reference'] ?? null;
            $event_name = $callbackData['event_name'] ?? null;
            $orderReference = $callbackData['order_reference'] ?? null;

            if (!$paymentReference)
            {
                Log::warning('EveryPay callback missing required data', $callbackData);

                return ['success' => false, 'error' => 'Missing required callback data'];
            }

            // Get current payment status
            $statusResponse = $this->getPaymentStatus($paymentReference);

            if (!$statusResponse['success'])
            {
                Log::error('EveryPay callback failed to get payment status', [
                    'payment_reference' => $paymentReference,
                    'callback_data' => $callbackData
                ]);

                return $statusResponse;
            }

            $paymentData = $statusResponse['data'];

            Log::info('EveryPay callback processed', [
                'payment_reference' => $paymentReference,
                'payment_method' => $paymentData['payment_method'],
                'payment_state' => $paymentData['payment_state'] ?? 'unknown'
            ]);

            return [
                'success' => true,
                'payment_reference' => $paymentReference,
                'order_reference' => $orderReference,
                'event_name' => $event_name ?? 'unknown',
                'payment_method' => $paymentData['payment_method'],
                'payment_state' => $paymentData['payment_state'] ?? 'unknown',
                'amount' => $paymentData['standing_amount'] ?? 0,
                'payment_data' => $paymentData
            ];

        } catch (\Exception $e) {
            Log::error('EveryPay callback processing exception', [
                'callback_data' => $callbackData,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return [
                'success' => false,
                'error' => 'Callback processing failed',
                'exception' => $e->getMessage()
            ];
        }
    }

    public function completePayment(array $paymentData)
    {
        Log::info('complete payment : completing payment for payment reference '. $paymentData['payment_reference']);
        $body = [
            'api_username' => $paymentData['api_username'],
            'timestamp' => Carbon::now()->toISOString(),
            'nonce' => $this->generateNonce(),
            'payment_reference' => $paymentData['payment_reference'],
        ];

        Log::info('complete payment : getting token from payment status request');
        $paymentStatus = $this->getPaymentStatus($paymentData['payment_reference']);
        Log::info('complete payment : result is ', $paymentStatus);

        if (!$paymentStatus['success'])
        {
            Log::error('complete payment : payment status unsuccessful', $paymentStatus);
            return $paymentStatus;
        }

        $body['token_details']['token'] = $paymentStatus['cc_details']['token'];

        Log::info('complete payment : assigned payment status. body is', $body);

        try {
            $response = Http::withBasicAuth($this->username, $this->password)
                ->post($this->baseUrl.'/payments/charge', $body);

            Log::info('complete payment : request sent. response is ', $response->json());

            if ($response->successful())
            {
                Log::info('complete payment : payment link retrieved ', $response->json('payment_link'));

                return $response->json('payment_link');
            }

            else
            {
                Log::error('complete payment : request was unsuccessful. body is', $body);

                return [
                    'error'  => 'failed while trying to connect to payment gateway',
                    'status' => $response->status()
                ];
            }

        } catch (Exception $e)
        {
            Log::error('complete payment : error while trying to send the request to get payment link');

            return [
                'error'  => 'failed while trying to connect to payment gateway',
                'status' => 500
            ];
        }
    }

    public function initiateOneOffPayment(string $amount, string $customerUrl = null): array
    {
        $orderReference = $this->generateOrderReference();
        $preferredCountry = match (app()->getLocale())
        {
            'lv'        => 'LV',
            'lt'        => 'LT',
            default     => 'EE'
        };

        $body = [
            'account_name'          => $this->accountName,
            'nonce'                 => $this->generateNonce(),
            'timestamp'             => Carbon::now()->toISOString(),
            'amount'                => $amount,
            'order_reference'       => $orderReference,
            'preferred_country'     => $preferredCountry,
            'locale'                => app()->getLocale(),
            'customer_url'          => $customerUrl ?? route('wallet.deposit.everypay.callback'),
            'api_username'          => $this->username
        ];

        try {
            Log::info('initializing one-off payment for order['.$orderReference.'] with request body : ', $body);
            Log::info('auth credentials : ', ['username' => $this->username, 'password' => $this->password]);
            $response = Http::withBasicAuth($this->username, $this->password)
                ->post($this->baseUrl.'/payments/oneoff', $body);

            $responseData = $response->json();

            Log::info('response of one-off payment for order['.$orderReference.'] : ', $responseData);

            if ($response->successful())
            {
                return [
                    'success'       => true,
                    'data'          => $responseData,
                    'redirect_url'  => $responseData['payment_link']
                ];
            }

            else
            {
                Log::error('one-off payment for order['.$orderReference.'] failed. data : ', $responseData);

                return [
                    'success' => false,
                    'error'   => 'payment initiation failed',
                    'status'  => $response->status()
                ];
            }
        } catch (Exception $exception)
        {
            Log::error('exception while trying to initialize one-off payment : '.$exception->getMessage());

            return [
                'success' => false,
                'error'   => 'payment initiation failed',
                'status'  => 500
            ];
        }
    }
}
