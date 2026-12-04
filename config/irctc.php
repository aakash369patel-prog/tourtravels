<?php

$host = env('RAPIDAPI_IRCTC_HOST', 'irctc1.p.rapidapi.com');

return [
    'key' => env('RAPIDAPI_KEY'),
    'host' => $host,
    'base_url' => 'https://'.$host,
    'cache_ttl' => (int) env('RAPIDAPI_IRCTC_CACHE_TTL', 3600),
    'endpoints' => [
        'search_station' => env('RAPIDAPI_SEARCH_STATION_URL', "https://{$host}/api/v1/searchStation"),
        'search_train' => env('RAPIDAPI_SEARCH_TRAIN_URL', "https://{$host}/api/v1/searchTrain"),
        'trains_between' => env('RAPIDAPI_TRAINS_BETWEEN_URL', "https://{$host}/api/v3/trainBetweenStations"),
        'train_schedule' => env('RAPIDAPI_TRAIN_SCHEDULE_URL', "https://{$host}/api/v1/getTrainSchedule"),
        'train_schedule_v2' => env('RAPIDAPI_TRAIN_SCHEDULE_V2_URL', "https://{$host}/api/v1/getTrainScheduleV2"),
        'seat_availability' => env('RAPIDAPI_SEAT_AVAILABILITY_URL', "https://{$host}/api/v1/checkSeatAvailability"),
        'seat_availability_v2' => env('RAPIDAPI_SEAT_AVAILABILITY_V2_URL', "https://{$host}/api/v2/checkSeatAvailability"),
        'fare' => env('RAPIDAPI_FARE_URL', "https://{$host}/api/v1/getFare"),
        'fare_v2' => env('RAPIDAPI_FARE_V2_URL', "https://{$host}/api/v2/getFare"),
        'train_classes' => env('RAPIDAPI_TRAIN_CLASSES_URL', "https://{$host}/api/v1/getTrainClasses"),
        'pnr_status' => env('RAPIDAPI_PNR_STATUS_URL', "https://{$host}/api/v3/getPNRStatus"),
        'live_status' => env('RAPIDAPI_LIVE_STATUS_URL', "https://{$host}/api/v1/liveTrainStatus"),
    ],
];