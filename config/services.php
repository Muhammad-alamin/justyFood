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

    'mailgun' => [
        'domain' => env('MAILGUN_DOMAIN'),
        'secret' => env('MAILGUN_SECRET'),
        'endpoint' => env('MAILGUN_ENDPOINT', 'api.mailgun.net'),
    ],

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],
    'google' => [
        'client_id' => '673507098397-5aneaknnhskcr4cveu6s5o4hh0vr8jtc.apps.googleusercontent.com',
        'client_secret' => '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',
        'redirect' => 'http://localhost:8000/authorized/google/callback',
    ],

    'mollie' => [
        'key' => 'test_F5RrQVkwUz3DgPwucQhsB7SBvHkFBm',
    ],

];
