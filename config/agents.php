<?php

return [

    /*
    |--------------------------------------------------------------------------
    | B2B agent portal
    |--------------------------------------------------------------------------
    */

    'enabled' => filter_var(env('AGENT_PORTAL_ENABLED', true), FILTER_VALIDATE_BOOLEAN),

    /** Extra % off public discounted price when package has no B2B override */
    'default_net_discount_percent' => (int) env('AGENT_DEFAULT_NET_DISCOUNT_PERCENT', 8),

    /** Commission = net booking total × this % (per-agent override on user record) */
    'default_commission_percent' => (float) env('AGENT_DEFAULT_COMMISSION_PERCENT', 10),
];