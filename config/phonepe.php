<?php

return [

    'client_id'      => env('PHONEPE_CLIENT_ID'),
    'client_secret'  => env('PHONEPE_CLIENT_SECRET'),
    'client_version' => env('PHONEPE_CLIENT_VERSION', 1),
    'env'            => env('PHONEPE_ENV', 'production'),

    'urls' => [
        'production' => [
            'oauth' => 'https://api.phonepe.com/apis/identity-manager/v1/oauth/token',
            'pg'    => 'https://api.phonepe.com/apis/pg',
        ],
        'sandbox' => [
            'oauth' => 'https://api-preprod.phonepe.com/apis/pg-sandbox/v1/oauth/token',
            'pg'    => 'https://api-preprod.phonepe.com/apis/pg-sandbox',
        ],
    ],

];