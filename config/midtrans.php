<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Midtrans Configuration
    |--------------------------------------------------------------------------
    */
    'server_key' => (string) env('MIDTRANS_SERVER_KEY', ''),
    'client_key' => (string) env('MIDTRANS_CLIENT_KEY', ''),
    'signature_server_key' => (string) env('MIDTRANS_SIGNATURE_SERVER_KEY', ''),
    'is_production' => env('MIDTRANS_IS_PRODUCTION', false),
    'is_sanitized' => env('MIDTRANS_IS_SANITIZED', true),
    'is_3ds' => env('MIDTRANS_IS_3DS', true),

    /*
    |--------------------------------------------------------------------------
    | Default Manual Bank Transfer Details (Fallback if Midtrans not configured)
    |--------------------------------------------------------------------------
    */
    'manual_bank' => [
        'bank_name' => env('BANK_TRANSFER_NAME', 'BCA'),
        'account_number' => env('BANK_TRANSFER_ACCOUNT', '1234567890'),
        'account_holder' => env('BANK_TRANSFER_HOLDER', 'Decak Handmade'),
    ],
];
