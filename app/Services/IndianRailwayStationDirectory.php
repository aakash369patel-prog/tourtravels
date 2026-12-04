<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;

class IndianRailwayStationDirectory
{
    private const DATA_FILE = 'data/indian_railway_stations.json';

    /**
     * @return array<int, array{code: string, name: string, state: string, label: string}>
     */
    public function search(string $query, int $limit = 12): array
    {
        $query = trim($query);
        if (strlen($query) < 2) {
            return [];
        }

        $needle = strtolower($query);
        $scored = [];

        foreach ($this->allStations() as $station) {
            $code = strtolower((string) ($station['station_code'] ?? ''));
            $name = strtolower((string) ($station['station_name'] ?? ''));
            $score = $this->scoreMatch($needle, $code, $name);
            if ($score <= 0) {
                continue;
            }
            $scored[] = [
                'score' => $score,
                'row' => $station,
            ];
        }

        usort($scored, static fn (array $a, array $b) => $b['score'] <=> $a['score']);

        $results = [];
        foreach (array_slice($scored, 0, $limit) as $item) {
            $results[] = $this->normalizeRow($item['row']);
        }

        return $results;
    }

    public function isAvailable(): bool
    {
        return is_readable(database_path(self::DATA_FILE));
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function allStations(): array
    {
        $path = database_path(self::DATA_FILE);
        if (! is_readable($path)) {
            return [];
        }

        $mtime = (string) filemtime($path);

        return Cache::remember('indian_railway.stations.'.$mtime, 60 * 60 * 24 * 30, function () use ($path) {
            $json = file_get_contents($path);
            if ($json === false) {
                return [];
            }
            $data = json_decode($json, true);

            return is_array($data) ? $data : [];
        });
    }

  private function scoreMatch(string $needle, string $code, string $name): int
    {
        if ($code === $needle) {
            return 1000;
        }
        if (str_starts_with($code, $needle)) {
            return 850;
        }
        if (str_contains($code, $needle)) {
            return 450;
        }
        if ($name === $needle) {
            return 900;
        }
        if (str_starts_with($name, $needle)) {
            return 700;
        }
        foreach (preg_split('/\s+/', $name) ?: [] as $word) {
            if (str_starts_with($word, $needle)) {
                return 550;
            }
        }
        if (str_contains($name, $needle)) {
            return 250;
        }

        return 0;
    }

    /**
     * @param  array<string, mixed>  $row
     * @return array{code: string, name: string, state: string, label: string}
     */
    private function normalizeRow(array $row): array
    {
        $code = strtoupper(trim((string) ($row['station_code'] ?? '')));
        $rawName = trim((string) ($row['station_name'] ?? ''));
        $name = $this->titleCaseStationName($rawName);

        return [
            'code' => $code,
            'name' => $name,
            'state' => '',
            'label' => trim($name.' ('.$code.')'),
        ];
    }

    private function titleCaseStationName(string $name): string
    {
        if ($name === '') {
            return '';
        }

        return mb_convert_case(mb_strtolower($name, 'UTF-8'), MB_CASE_TITLE, 'UTF-8');
    }
}