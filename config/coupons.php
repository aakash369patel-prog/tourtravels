<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Promo codes & seasonal offers
    |--------------------------------------------------------------------------
    */

    'enabled' => filter_var(env('COUPONS_ENABLED', true), FILTER_VALIDATE_BOOLEAN),

];