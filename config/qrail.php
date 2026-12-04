<?php

$baseUrl = rtrim((string) env('QRAIL_BASE_URL', 'https://qrail.in/api'), '/');
$version = (string) env('QRAIL_API_VERSION', 'v3');

return [
    'key' => trim((string) env('QRAIL_API_KEY', '')),
    'base_url' => $baseUrl,
    'version' => $version,
    'cache_ttl' => (int) env('QRAIL_CACHE_TTL', 300),
    /*
     * Train list (trains between stations).
     * Placeholders: {version}, {from}, {to}, {date}, {key}
     * Override QRAIL_TRAINS_BETWEEN_PATH if your Qrail API doc shows a different path.
     */
    'trains_between_path' => env(
        'QRAIL_TRAINS_BETWEEN_PATH',
        '{version}/trains/between/{from}/{to}/{date}/{key}',
    ),
    'date_format' => env('QRAIL_DATE_FORMAT', 'd-m-Y'),
    'key_in_path' => filter_var(env('QRAIL_KEY_IN_PATH', true), FILTER_VALIDATE_BOOLEAN),
    'key_query' => env('QRAIL_KEY_QUERY', ''),
    'key_header' => env('QRAIL_KEY_HEADER', ''),
    'timeout' => (int) env('QRAIL_HTTP_TIMEOUT', 45),
    'http_proxy' => env('QRAIL_HTTP_PROXY', env('HTTPS_PROXY', env('HTTP_PROXY'))),
];