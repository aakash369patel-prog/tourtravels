<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Online advance payments (optional)
    |--------------------------------------------------------------------------
    |
    | Requires customer login. Enable with PAYMENTS_ENABLED=true and Razorpay keys.
    | Admin can override via Site Settings → Payments enabled.
    |
    */

    'enabled' => filter_var(env('PAYMENTS_ENABLED', false), FILTER_VALIDATE_BOOLEAN),

    'gateway' => env('PAYMENT_GATEWAY', 'razorpay'),

    'currency' => env('PAYMENT_CURRENCY', 'INR'),

    'send_receipt_email' => filter_var(env('PAYMENT_SEND_RECEIPT_EMAIL', true), FILTER_VALIDATE_BOOLEAN),

    'notify_admin' => filter_var(env('PAYMENT_NOTIFY_ADMIN', true), FILTER_VALIDATE_BOOLEAN),

    /** When package has no book_advance_amount, advance = percent of estimated total (min ₹100). */
    'advance_fallback_percent' => (int) env('PAYMENT_ADVANCE_FALLBACK_PERCENT', 30),

    'razorpay' => [
        'key_id' => env('RAZORPAY_KEY_ID'),
        'key_secret' => env('RAZORPAY_KEY_SECRET'),
    ],

    'payu' => [
        'merchant_key' => env('PAYU_MERCHANT_KEY'),
        'merchant_salt' => env('PAYU_MERCHANT_SALT'),
        'env' => env('PAYU_ENV', 'test'),
    ],

];