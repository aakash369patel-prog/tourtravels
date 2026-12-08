<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Booking enquiry notifications
    |--------------------------------------------------------------------------
    |
    | Admin inboxes: comma-separated BOOKING_NOTIFY_ADMIN_EMAILS in .env, or
    | the "booking_notify_email" value in Admin → Site Settings.
    |
    */

    'admin_emails' => array_values(array_filter(array_map(
        'trim',
        explode(',', (string) env('BOOKING_NOTIFY_ADMIN_EMAILS', ''))
    ))),

    'send_customer_email' => env('BOOKING_NOTIFY_CUSTOMER_EMAIL', true),

    'whatsapp' => [
        'enabled' => filter_var(env('WHATSAPP_NOTIFY_ENABLED', false), FILTER_VALIDATE_BOOLEAN),
        'driver' => env('WHATSAPP_DRIVER', 'twilio'),
        'notify_customer' => filter_var(env('WHATSAPP_NOTIFY_CUSTOMER', false), FILTER_VALIDATE_BOOLEAN),
        'admin_phone' => env('WHATSAPP_ADMIN_PHONE'),
        'twilio' => [
            'account_sid' => env('TWILIO_ACCOUNT_SID'),
            'auth_token' => env('TWILIO_AUTH_TOKEN'),
            'from' => env('TWILIO_WHATSAPP_FROM'),
        ],
        'meta' => [
            'token' => env('WHATSAPP_META_TOKEN'),
            'phone_number_id' => env('WHATSAPP_META_PHONE_NUMBER_ID'),
        ],
    ],

];