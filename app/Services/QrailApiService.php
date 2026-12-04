<?php

namespace App\Services;

use App\Exceptions\IrctcApiException;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class QrailApiService
{
    public function isConfigured(): bool
    {
        $key = config('qrail.key');

        return is_string($key) && $key !== '';
    }

    public function trainsBetweenStations(string $fromCode, string $toCode, string $journeyDateYmd): array
    {
        $fromCode = strtoupper(trim($fromCode));
        $toCode = strtoupper(trim($toCode));
        $date = Carbon::parse($journeyDateYmd)->format((string) config('qrail.date_format'));

        $cacheKey = 'qrail.trains-between.'.md5($fromCode.$toCode.$date);
        $ttl = (int) config('qrail.cache_ttl', 300);

        return Cache::remember($cacheKey, $ttl, function () use ($fromCode, $toCode, $date) {
            $url = $this->buildTrainsBetweenUrl($fromCode, $toCode, $date);
            $payload = $this->request($url);

            $rows = $this->extractTrains($payload);

            return array_map(fn (array $row) => $this->normalizeBetweenTrain($row), $rows);
        });
    }

    /**
     * @return array<int, string>
     */
    public function commonTravelClasses(): array
    {
        return [
            '1A' => 'AC First Class (1A)',
            '2A' => 'AC 2 Tier (2A)',
            '3A' => 'AC 3 Tier (3A)',
            'SL' => 'Sleeper (SL)',
            'CC' => 'Chair Car (CC)',
            '2S' => 'Second Sitting (2S)',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function quotaOptions(): array
    {
        return [
            'GN' => 'General',
            'TQ' => 'Tatkal',
            'PT' => 'Premium Tatkal',
            'LD' => 'Ladies',
        ];
    }

  private function buildTrainsBetweenUrl(string $fromCode, string $toCode, string $date): string
    {
        $pathTemplate = (string) config('qrail.trains_between_path');
        $key = (string) config('qrail.key');

        $replacements = [
            '{version}' => (string) config('qrail.version'),
            '{from}' => $fromCode,
            '{to}' => $toCode,
            '{date}' => $date,
            '{key}' => $key,
        ];

        $path = str_replace(array_keys($replacements), array_values($replacements), $pathTemplate);

        if (! config('qrail.key_in_path', true)) {
            $path = str_replace($key, '', $path);
            $path = preg_replace('#/+#', '/', $path) ?? $path;
            $path = rtrim($path, '/');
        }

        return rtrim((string) config('qrail.base_url'), '/').'/'.ltrim($path, '/');
    }

    private function request(string $url): array
    {
        if (! $this->isConfigured()) {
            throw new IrctcApiException('Qrail API key is not configured. Add QRAIL_API_KEY to your .env file.');
        }

        $headers = [];
        $headerName = config('qrail.key_header');
        if (is_string($headerName) && $headerName !== '') {
            $headers[$headerName] = (string) config('qrail.key');
        }

        $query = [];
        $queryKey = config('qrail.key_query');
        if (is_string($queryKey) && $queryKey !== '' && ! config('qrail.key_in_path', true)) {
            $query[$queryKey] = (string) config('qrail.key');
        }

        $client = Http::timeout((int) config('qrail.timeout', 45))
            ->withHeaders(array_merge([
                'Accept' => 'application/json',
                'User-Agent' => config('app.name', 'Laravel').'/1.0',
            ], $headers))
            ->withOptions($this->httpClientOptions());

        try {
            $response = $client->get($url, $query);
        } catch (\Throwable $e) {
            Log::warning('Qrail API request failed', ['url' => $this->redactUrl($url), 'error' => $e->getMessage()]);
            throw new IrctcApiException($this->connectionErrorMessage($e));
        }

        $json = $response->json();

        if (! is_array($json)) {
            throw new IrctcApiException('Unexpected response from Qrail train service.', $response->status());
        }

        if (($json['success'] ?? null) === false) {
            $message = is_string($json['error'] ?? null)
                ? $json['error']
                : (is_string($json['message'] ?? null) ? $json['message'] : 'Qrail returned an error.');
            if (stripos($message, 'unauthorized') !== false) {
                $message = 'Qrail rejected the API key. Copy a fresh key from qrail.in → My Account → API, ensure your plan is active, and whitelisted IPs if you use that feature.';
            }
            throw new IrctcApiException($message, $response->status());
        }

        if ($response->failed()) {
            $message = is_string($json['message'] ?? null) ? $json['message'] : 'Qrail train service returned an error.';
            throw new IrctcApiException($message, $response->status());
        }

        return $json;
    }

    /**
     * @return array<string, mixed>
     */
    private function httpClientOptions(): array
    {
        $options = [
            'curl' => [
                CURLOPT_IPRESOLVE => CURL_IPRESOLVE_V4,
            ],
        ];

        $proxy = config('qrail.http_proxy');
        if (is_string($proxy) && $proxy !== '') {
            $options['proxy'] = $proxy;
        }

        return $options;
    }

    private function connectionErrorMessage(\Throwable $e): string
    {
        $detail = $e->getMessage();
        if (str_contains($detail, 'cURL error 35') || str_contains($detail, 'Connection was reset')) {
            return 'Cannot connect to Qrail (HTTPS blocked or interrupted on this network). Use official base URL https://qrail.in/api (v3), try mobile data or VPN, or set QRAIL_HTTP_PROXY if you are behind a corporate proxy.';
        }

        return 'Unable to reach Qrail train service. Please try again later.';
    }

    private function redactUrl(string $url): string
    {
        $key = (string) config('qrail.key');
        if ($key === '') {
            return $url;
        }

        return str_replace($key, '[REDACTED]', $url);
    }

    private function extractTrains(array $payload): array
    {
        if (isset($payload['data']['trains']) && is_array($payload['data']['trains'])) {
            return array_values($payload['data']['trains']);
        }

        if (isset($payload['trains']) && is_array($payload['trains'])) {
            return array_values($payload['trains']);
        }

        $data = $payload['data'] ?? $payload;

        if (! is_array($data)) {
            return [];
        }

        if ($data !== [] && array_is_list($data)) {
            return $data;
        }

        return [];
    }

    private function normalizeBetweenTrain(array $row): array
    {
        $classes = $row['class_type'] ?? $row['classType'] ?? $row['classes'] ?? [];
        if (! is_array($classes)) {
            $classes = [];
        }

        $runDays = $row['run_days'] ?? $row['runs_on'] ?? $row['train_run_days'] ?? '';
        if (is_array($runDays)) {
            $runDays = implode(', ', $runDays);
        }

        return [
            'train_number' => (string) ($row['train_number'] ?? $row['trainNumber'] ?? $row['train_no'] ?? $row['number'] ?? ''),
            'train_name' => (string) ($row['train_name'] ?? $row['trainName'] ?? $row['name'] ?? ''),
            'from_station' => $this->stationLabel($row, 'from'),
            'to_station' => $this->stationLabel($row, 'to'),
            'from_time' => (string) ($row['from_std'] ?? $row['from_time'] ?? $row['departure_time'] ?? $row['departure'] ?? ''),
            'to_time' => (string) ($row['to_std'] ?? $row['to_time'] ?? $row['arrival_time'] ?? $row['arrival'] ?? ''),
            'duration' => $this->formatDuration($row),
            'run_days' => (string) $runDays,
            'train_type' => (string) ($row['train_type'] ?? $row['type'] ?? $row['category'] ?? ''),
            'classes' => $classes,
            'raw' => $row,
        ];
    }

    private function stationLabel(array $row, string $side): string
    {
        $value = $row[$side] ?? null;
        if (is_array($value)) {
            $name = (string) ($value['name'] ?? '');
            $code = (string) ($value['code'] ?? '');
            if ($name !== '' && $code !== '') {
                return $name;
            }

            return $name !== '' ? $name : $code;
        }

        $legacy = $side === 'from'
            ? ($row['from_stn_name'] ?? $row['from_station_name'] ?? '')
            : ($row['to_stn_name'] ?? $row['to_station_name'] ?? '');

        return (string) ($legacy !== '' ? $legacy : $value);
    }

    private function formatDuration(array $row): string
    {
        $duration = $row['duration'] ?? $row['travel_time'] ?? $row['total_journey_time'] ?? null;
        if (is_string($duration) && $duration !== '') {
            return $duration;
        }

        $minutes = $row['duration_minutes'] ?? $row['duration_min'] ?? null;
        if (is_numeric($minutes)) {
            $minutes = (int) $minutes;
            $hours = intdiv($minutes, 60);
            $mins = $minutes % 60;

            return sprintf('%d:%02d', $hours, $mins);
        }

        return '';
    }
}