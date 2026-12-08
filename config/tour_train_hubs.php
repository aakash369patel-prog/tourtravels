<?php

/**
 * Default railway stations for tour + train combo suggestions.
 * Admins can override per package in Admin → Packages → Tour + train combo.
 */
return [

    'departure' => [
        'Delhi' => ['code' => 'NDLS', 'name' => 'New Delhi'],
        'Chandigarh' => ['code' => 'CDG', 'name' => 'Chandigarh'],
        'Jaipur' => ['code' => 'JP', 'name' => 'Jaipur'],
        'Leh' => null,
    ],

    'destination_hub' => [
        'Manali' => [
            'code' => 'CDG',
            'name' => 'Chandigarh',
            'transfer' => 'Road transfer from Chandigarh to Manali is covered in your tour package.',
        ],
        'Shimla' => [
            'code' => 'KLK',
            'name' => 'Kalka',
            'transfer' => 'Continue to Shimla by scenic road or toy train from Kalka.',
        ],
        'Agra' => [
            'code' => 'AGC',
            'name' => 'Agra Cantt',
            'transfer' => null,
        ],
        'Jaipur' => [
            'code' => 'JP',
            'name' => 'Jaipur',
            'transfer' => null,
        ],
        'Jodhpur' => [
            'code' => 'JU',
            'name' => 'Jodhpur',
            'transfer' => null,
        ],
        'Udaipur' => [
            'code' => 'UDZ',
            'name' => 'Udaipur City',
            'transfer' => null,
        ],
        'Srinagar' => [
            'code' => 'JAT',
            'name' => 'Jammu Tawi',
            'transfer' => 'Surface transfer or flight connection to Kashmir as per itinerary.',
        ],
        'Mussoorie' => [
            'code' => 'DDN',
            'name' => 'Dehradun',
            'transfer' => 'Short road transfer to Mussoorie included.',
        ],
        'Rishikesh' => [
            'code' => 'HW',
            'name' => 'Haridwar',
            'transfer' => 'Road transfer to Rishikesh included in package.',
        ],
        'Leh' => null,
    ],

];