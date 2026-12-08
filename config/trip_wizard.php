<?php

return [

    'enabled' => filter_var(env('TRIP_WIZARD_ENABLED', true), FILTER_VALIDATE_BOOLEAN),

    /** Extra % added to hotel subtotal (transfers, meals estimate) */
    'extras_percent' => (int) env('TRIP_WIZARD_EXTRAS_PERCENT', 15),

    'hotel_stars' => [
        3 => ['label' => '3★ Comfortable', 'hint' => 'Clean budget hotels & guesthouses'],
        4 => ['label' => '4★ Premium', 'hint' => 'Popular mid-range hotels'],
        5 => ['label' => '5★ Luxury', 'hint' => 'Top resorts & five-star stays'],
    ],

];