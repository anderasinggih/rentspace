<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Cross-Origin Resource Sharing (CORS) Configuration
    |--------------------------------------------------------------------------
    |
    | Endpoint `/api/rentalin-media/*` ditangani secara spesifik oleh middleware
    | `App\Http\Middleware\RentalinMediaCors` agar header Origin tidak ditimpa
    | menjadi wildcard `*`.
    |
    */

    'paths' => ['api/v1/*', 'sanctum/csrf-cookie'],

    'allowed_methods' => ['*'],

    'allowed_origins' => ['*'],

    'allowed_origins_patterns' => [],

    'allowed_headers' => ['*'],

    'exposed_headers' => [],

    'max_age' => 0,

    'supports_credentials' => false,

];
