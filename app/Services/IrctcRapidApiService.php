<?php

namespace App\Services;

use App\Exceptions\IrctcApiException;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class IrctcRapidApiService
{
    public function isConfigured(): bool
    {
        $key = config('irctc.key');

        return is_string($key) && $key !== '';
    }

    public function searchStations(string $query): array
    {
        $query = trim($query);
        if (strlen($query) < 2) {
            return [];
        }

        $cacheKey = 'irctc.stations.'.md5(strtolower($query));
        $ttl = config('irctc.cache_ttl', 3600);

        return Cache::remember($cacheKey, $ttl, function () use ($query) {
            $payload = $this->request(config('irctc.endpoints.search_station'), ['query' => $query]);

            return $this->extractList($payload);
        });
    }

    public function trainsBetweenStations(string $fromCode, string $toCode, string $journeyDateYmd): array
    {
        $fromCode = strtoupper(trim($fromCode));
        $toCode = strtoupper(trim($toCode));
        $date = $this->toApiDate($journeyDateYmd);

        $payload = $this->request(config('irctc.endpoints.trains_between'), [
            'fromStationCode' => $fromCode,
            'toStationCode' => $toCode,
            'dateOfJourney' => $date,
        ]);

        $rows = $this->extractList($payload);

        return array_map(fn (array $row) => $this->normalizeBetweenTrain($row), $rows);
    }

    public function getTrainSchedule(string $trainNo): array
    {
        return $this->request(config('irctc.endpoints.train_schedule'), [
            'trainNo' => $trainNo,
        ]);
    }

    public function getTrainClasses(string $trainNo): array
    {
        $payload = $this->request(config('irctc.endpoints.train_classes'), [
            'trainNo' => $trainNo,
        ]);

        return $this->extractList($payload);
    }

    public function checkSeatAvailability(
        string $trainNo,
        string $fromCode,
        string $toCode,
        string $journeyDateYmd,
        string $classType,
        string $quota = 'GN',
    ): array {
        return $this->request(config('irctc.endpoints.seat_availability_v2'), [
            'trainNo' => $trainNo,
            'fromStationCode' => strtoupper($fromCode),
            'toStationCode' => strtoupper($toCode),
            'date' => $this->toApiDate($journeyDateYmd),
            'classType' => $classType,
            'quota' => $quota,
        ]);
    }

    public function getFare(
        string $trainNo,
        string $fromCode,
        string $toCode,
        string $journeyDateYmd,
        string $classType,
        string $quota = 'GN',
    ): array {
        return $this->request(config('irctc.endpoints.fare'), [
            'trainNo' => $trainNo,
            'fromStationCode' => strtoupper($fromCode),
            'toStationCode' => strtoupper($toCode),
            'date' => $this->toApiDate($journeyDateYmd),
            'classType' => $classType,
            'quota' => $quota,
        ]);
    }

    public function getPnrStatus(string $pnr): array
    {
        return $this->request(config('irctc.endpoints.pnr_status'), [
            'pnrNumber' => preg_replace('/\D/', '', $pnr),
        ]);
    }

    public function liveTrainStatus(string $trainNo, int $startDay = 1): array
    {
        return $this->request(config('irctc.endpoints.live_status'), [
            'trainNo' => $trainNo,
            'startDay' => $startDay,
        ]);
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
     * @return array<int, string>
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

    private function request(string $url, array $query): array
    {
        if (! $this->isConfigured()) {
            throw new IrctcApiException('IRCTC API key is not configured. Add RAPIDAPI_KEY to your .env file.');
        }

        try {
            $response = Http::timeout(45)
                ->withHeaders([
                    'X-RapidAPI-Key' => config('irctc.key'),
                    'X-RapidAPI-Host' => config('irctc.host'),
                ])
                ->get($url, $query);
        } catch (\Throwable $e) {
            Log::warning('IRCTC API request failed', ['url' => $url, 'error' => $e->getMessage()]);
            throw new IrctcApiException('Unable to reach train booking service. Please try again later.');
        }

        $json = $response->json();

        if (! is_array($json)) {
            throw new IrctcApiException('Unexpected response from train booking service.', $response->status());
        }

        if (isset($json['message']) && ! isset($json['status'])) {
            throw new IrctcApiException((string) $json['message'], $response->status());
        }

        if (isset($json['status']) && $json['status'] === false) {
            $message = is_string($json['message'] ?? null) ? $json['message'] : 'Train booking service returned an error.';
            throw new IrctcApiException($message, $response->status());
        }

        return $json;
    }

    private function extractList(array $payload): array
    {
        $data = $payload['data'] ?? $payload;

        return is_array($data) ? array_values($data) : [];
    }

    private function toApiDate(string $ymd): string
    {
        return Carbon::parse($ymd)->format('d-m-Y');
    }

    private function normalizeBetweenTrain(array $row): array
    {
        $classes = $row['class_type'] ?? $row['classType'] ?? $row['classes'] ?? [];
        if (! is_array($classes)) {
            $classes = [];
        }

        return [
            'train_number' => (string) ($row['train_number'] ?? $row['trainNumber'] ?? $row['train_no'] ?? ''),
            'train_name' => (string) ($row['train_name'] ?? $row['trainName'] ?? ''),
            'from_station' => (string) ($row['from_stn_name'] ?? $row['from_station_name'] ?? $row['from'] ?? ''),
            'to_station' => (string) ($row['to_stn_name'] ?? $row['to_station_name'] ?? $row['to'] ?? ''),
            'from_time' => (string) ($row['from_std'] ?? $row['from_time'] ?? $row['departure_time'] ?? ''),
            'to_time' => (string) ($row['to_std'] ?? $row['to_time'] ?? $row['arrival_time'] ?? ''),
            'duration' => (string) ($row['duration'] ?? $row['travel_time'] ?? $row['total_journey_time'] ?? ''),
            'run_days' => (string) ($row['run_days'] ?? $row['runs_on'] ?? $row['train_run_days'] ?? ''),
            'train_type' => (string) ($row['train_type'] ?? $row['type'] ?? ''),
            'classes' => $classes,
            'raw' => $row,
        ];
    }
}