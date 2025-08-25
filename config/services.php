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

    'facebook' => [
        'client_id' => env('FACEBOOK_CLIENT_ID'),
        'client_secret' => env('FACEBOOK_CLIENT_SECRET'),
        'redirect' => env('FACEBOOK_REDIRECT_URI'),
    ],

    'messenger' => [
        'url' => env('MESSENGER_API_URL', 'https://api.messenger.ee/api'),
        'api_token' => env('MESSENGER_API_TOKEN', 'HgUckGimcIZQg6zlSX26y3H8zXTXqdH9Zk4nyp82B525Us04B8ZmPfviVjIT'),
        'sender' => env('MESSENGER_SENDER', 'SafePocket'),
        'test_mode' => env('MESSENGER_TEST_MODE', true),
    ],

    'firebase' => [
        'server_key' => env('FIREBASE_SERVER_KEY'),
        'sender_id' => env('FIREBASE_SENDER_ID', '229991452742'),
        'project_id' => env('FIREBASE_PROJECT_ID', 'safepocket-95a03'),
        'vapid_key' => env('FIREBASE_VAPID_KEY'),
        'service_account_json' => env('FIREBASE_SERVICE_ACCOUNT_JSON'),
        'service_account_path' => env('FIREBASE_SERVICE_ACCOUNT_PATH'),
        'service_account_storage_path' => env('FIREBASE_SERVICE_ACCOUNT_STORAGE_PATH', 'firebase/service-account.json'),
        'allowed_domains' => [
            'localhost',
            '127.0.0.1',
            'safepocket.eu',
            'www.safepocket.eu',
            'dev.safepocket.eu', // if you have a dev subdomain
        ],
    ],

    'everypay' => [
        'base_url' => env('EVERYPAY_BASE_URL', 'https://igw-demo.every-pay.com/api/v4'),
        'username' => env('EVERYPAY_USERNAME'),
        'password' => env('EVERYPAY_PASSWORD'),
        'account_name' => env('EVERYPAY_ACCOUNT_NAME', 'EUR3D1'),
        'test_mode' => env('EVERYPAY_TEST_MODE', true),
    ],

];
