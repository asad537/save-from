<?php

return [

    'admin' => [
        'email' => env('ADMIN_EMAIL', 'admin@save-froms.net'),
        'password_hash' => env('ADMIN_PASSWORD_HASH'),
    ],

    'indexnow' => [
        // IndexNow key; the file <key>.txt must be served at the site root.
        'key' => env('INDEXNOW_KEY'),
    ],

    'vidssave' => [
        'endpoint' => env('VIDSSAVE_ENDPOINT', 'https://api.vidssave.com/api/contentsite_api/media/parse'),
        'plugin_endpoint' => env('VIDSSAVE_PLUGIN_ENDPOINT', 'https://plugin.vidssave.com/api/plugin'),
        'auth' => env('VIDSSAVE_AUTH'),
        'domain' => env('VIDSSAVE_DOMAIN', 'api-ak.vidssave.com'),
    ],

    // Fallback media resolver (RapidAPI "social download all in one"). Used when
    // the primary vidssave engine is unreachable or returns no media resources.
    'rapidapi' => [
        'key' => env('RAPIDAPI_KEY'),
        'host' => env('RAPIDAPI_HOST', 'social-download-all-in-one.p.rapidapi.com'),
        'base_url' => env('RAPIDAPI_BASE_URL', 'https://social-download-all-in-one.p.rapidapi.com/'),
    ],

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

];
