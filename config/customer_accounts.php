<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Customer accounts (optional)
    |--------------------------------------------------------------------------
    |
    | When enabled, customers may register/login for wishlist, enquiry history,
    | and status tracking. Guests can still submit enquiries without an account.
    |
    */

    'enabled' => filter_var(env('CUSTOMER_ACCOUNTS_ENABLED', true), FILTER_VALIDATE_BOOLEAN),

    'inquiry_statuses' => [
        'new' => 'Submitted',
        'contacted' => 'Team contacted you',
        'quoted' => 'Quote shared',
        'booked' => 'Booked',
        'closed' => 'Closed',
    ],

];