<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Resend, Postmark, AWS, and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'postmark' => [
        'key' => env('POSTMARK_API_KEY'),
    ],

    'resend' => [
        'key' => env('RESEND_API_KEY'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    'bridge' => [
        'base_url' => env('SSO_BRIDGE_URL', 'https://bridge.uinssc.ac.id'),
        'timeout' => (int) env('SSO_TIMEOUT', 10),
        'email_fallback_domain' => env('SSO_EMAIL_FALLBACK_DOMAIN', 'sso.uinssc.ac.id'),
        'verify_ssl' => filter_var(env('SSO_VERIFY_SSL', true), FILTER_VALIDATE_BOOLEAN),
        'allow_public_registration' => filter_var(env('ALLOW_PUBLIC_REGISTRATION', false), FILTER_VALIDATE_BOOLEAN),
    ],

];
