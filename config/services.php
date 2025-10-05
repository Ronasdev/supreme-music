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
        'scheme' => 'https',
    ],

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Orange Money Mali Configuration
    |--------------------------------------------------------------------------
    |
    | Configuration pour l'intégration du système de paiement Orange Money Mali
    | Utilise l'API WebPay d'Orange Money pour traiter les paiements
    |
    */
    'orange_money' => [
        'client_id' => env('ORANGE_MONEY_CLIENT_ID'),
        'client_secret' => env('ORANGE_MONEY_CLIENT_SECRET'),
        'base_url' => env('ORANGE_MONEY_BASE_URL', 'https://api.orange.com'),
        'callback_url' => env('ORANGE_MONEY_CALLBACK_URL'),
        'webhook_url' => env('ORANGE_MONEY_WEBHOOK_URL'),
        'merchant_key' => env('ORANGE_MONEY_MERCHANT_KEY'),
        'environment' => env('ORANGE_MONEY_ENVIRONMENT', 'sandbox'), // sandbox ou production
    ],

];
