<?php

namespace App\Support;

class TourPackageContentParser
{
    /**
     * @return list<array{day: int, title: string, body: string}>
     */
    public static function itineraryDaysFromText(?string $text): array
    {
        return collect(preg_split('/\r\n|\r|\n/', $text ?? ''))
            ->map(fn ($line) => trim($line))
            ->filter()
            ->map(function (string $line) {
                $parts = array_map('trim', explode('|', $line));

                $day = (int) preg_replace('/\D/', '', $parts[0] ?? '0');
                if ($day < 1) {
                    $day = 1;
                }

                $title = $parts[1] ?? ('Day '.$day);
                $body = $parts[2] ?? ($parts[1] ?? '');

                if (count($parts) === 2 && ! str_contains($parts[0], 'Day')) {
                    $title = $parts[0];
                    $body = $parts[1];
                    $day = 0;
                }

                return [
                    'day' => $day,
                    'title' => $title,
                    'body' => $body,
                ];
            })
            ->values()
            ->map(function (array $row, int $index) {
                if ($row['day'] < 1) {
                    $row['day'] = $index + 1;
                }

                return $row;
            })
            ->all();
    }

    /**
     * @return list<array{slug: string, label: string, price: float, billing: string}>
     */
    public static function addonsFromText(?string $text): array
    {
        return collect(preg_split('/\r\n|\r|\n/', $text ?? ''))
            ->map(fn ($line) => trim($line))
            ->filter()
            ->map(function (string $line) {
                $parts = array_map('trim', explode('|', $line));
                $label = $parts[0] ?? 'Add-on';
                $price = (float) ($parts[1] ?? 0);
                $billing = strtolower($parts[2] ?? 'per_person');
                if (! in_array($billing, ['per_person', 'per_booking'], true)) {
                    $billing = 'per_person';
                }

                return [
                    'slug' => \Illuminate\Support\Str::slug($label),
                    'label' => $label,
                    'price' => max(0, $price),
                    'billing' => $billing,
                ];
            })
            ->values()
            ->all();
    }

    /**
     * @param  list<array{day: int, title: string, body: string}>|null  $days
     */
    public static function itineraryDaysToText(?array $days): string
    {
        if (empty($days)) {
            return '';
        }

        return collect($days)->map(function ($day) {
            $n = (int) ($day['day'] ?? 0);
            $title = trim((string) ($day['title'] ?? ''));
            $body = trim((string) ($day['body'] ?? ''));

            return "Day {$n}|{$title}|{$body}";
        })->implode("\n");
    }

    /**
     * @param  list<array{label: string, price: float, billing: string}>|null  $addons
     */
    public static function addonsToText(?array $addons): string
    {
        if (empty($addons)) {
            return '';
        }

        return collect($addons)->map(function ($addon) {
            $label = $addon['label'] ?? 'Add-on';
            $price = $addon['price'] ?? 0;
            $billing = $addon['billing'] ?? 'per_person';

            return "{$label}|{$price}|{$billing}";
        })->implode("\n");
    }
}