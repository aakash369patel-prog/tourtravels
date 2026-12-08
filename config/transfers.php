<?php

return [

    'enabled' => filter_var(env('TRANSFERS_ENABLED', true), FILTER_VALIDATE_BOOLEAN),

    'vehicle_types' => [
        'sedan' => ['label' => 'Sedan', 'seats' => '4+1', 'icon' => '🚗'],
        'innova' => ['label' => 'Innova / SUV', 'seats' => '6+1', 'icon' => '🚙'],
        'tempo' => ['label' => 'Tempo Traveller', 'seats' => '12+1', 'icon' => '🚐'],
    ],

];