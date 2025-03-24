<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'resend' => [
        'key' => env('RESEND_KEY'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    'brevo' => [
        'key' => env('BREVO_API_KEY'),
        'sender_name' => env('BREVO_SENDER_NAME', 'SafePocket'),
        'sender_email' => env('BREVO_SENDER_EMAIL', 'noreply@safepocket.com'),
    ],

    'google' => [
        'client_id' => env('GOOGLE_CLIENT_ID'),
        'client_secret' => env('GOOGLE_CLIENT_SECRET'),
        'redirect' => env('GOOGLE_REDIRECT_URI', '/auth/google/callback'),
    ],

    'messenger' => [
        'url' => env('MESSENGER_API_URL', 'https://api.messenger.ee/api'),
        'api_token' => env('MESSENGER_API_TOKEN', 'HgUckGimcIZQg6zlSX26y3H8zXTXqdH9Zk4nyp82B525Us04B8ZmPfviVjIT'),
        'sender' => env('MESSENGER_SENDER', 'SafePocket'),
        'test_mode' => env('MESSENGER_TEST_MODE', true),
    ],

];
