<?php

namespace App\Support;

use App\Models\TourPackage;
use Illuminate\Support\Facades\Route;

class TourTrainCombo
{
    /**
     * @return array{
     *   title: string,
     *   from_code: string,
     *   to_code: string,
     *   from_label: string,
     *   to_label: string,
     *   train_class: string,
     *   transfer_note: ?string,
     *   package_slug: string,
     *   package_title: string,
     * }|null
     */
    public static function forPackage(TourPackage $package): ?array
    {
        $stored = $package->train_combo;
        if (is_array($stored) && filter_var($stored['enabled'] ?? false, FILTER_VALIDATE_BOOLEAN)) {
            $normalized = self::normalizeArray($stored, $package);
            if ($normalized !== null) {
                return $normalized;
            }
        }

        return self::suggestFromCatalog($package);
    }

    /**
     * @param  array<string, mixed>  $combo
     */
    public static function buildSearchUrl(array $combo, ?string $journeyDate = null): string
    {
        $params = [
            'from_code' => $combo['from_code'],
            'to_code' => $combo['to_code'],
            'from_label' => $combo['from_label'],
            'to_label' => $combo['to_label'],
            'package' => $combo['package_slug'],
        ];

        if (! empty($combo['train_class'])) {
            $params['train_class'] = $combo['train_class'];
        }

        if ($journeyDate) {
            $params['journey_date'] = $journeyDate;
        }

        return route('trains.index', $params);
    }

    /**
     * @return array<string, mixed>|null
     */
    public static function fromAdminInput(array $input): ?array
    {
        if (! filter_var($input['train_combo_enabled'] ?? false, FILTER_VALIDATE_BOOLEAN)) {
            return null;
        }

        $fromCode = strtoupper(trim((string) ($input['train_combo_from_code'] ?? '')));
        $toCode = strtoupper(trim((string) ($input['train_combo_to_code'] ?? '')));
        if ($fromCode === '' || $toCode === '' || $fromCode === $toCode) {
            return null;
        }

        return [
            'enabled' => true,
            'title' => trim((string) ($input['train_combo_title'] ?? '')) ?: null,
            'from_code' => $fromCode,
            'to_code' => $toCode,
            'from_label' => trim((string) ($input['train_combo_from_label'] ?? '')),
            'to_label' => trim((string) ($input['train_combo_to_label'] ?? '')),
            'train_class' => trim((string) ($input['train_combo_class'] ?? '')),
            'transfer_note' => trim((string) ($input['train_combo_transfer_note'] ?? '')) ?: null,
        ];
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>|null
     */
    private static function normalizeArray(array $data, TourPackage $package): ?array
    {
        $from = strtoupper(trim((string) ($data['from_code'] ?? '')));
        $to = strtoupper(trim((string) ($data['to_code'] ?? '')));
        if ($from === '' || $to === '' || $from === $to) {
            return null;
        }

        $fromLabel = trim((string) ($data['from_label'] ?? ''));
        $toLabel = trim((string) ($data['to_label'] ?? ''));

        return [
            'title' => trim((string) ($data['title'] ?? '')) ?: self::defaultTitle($fromLabel, $toLabel, $from, $to),
            'from_code' => $from,
            'to_code' => $to,
            'from_label' => $fromLabel !== '' ? $fromLabel : $from,
            'to_label' => $toLabel !== '' ? $toLabel : $to,
            'train_class' => trim((string) ($data['train_class'] ?? '')),
            'transfer_note' => isset($data['transfer_note']) ? trim((string) $data['transfer_note']) : null,
            'package_slug' => $package->slug,
            'package_title' => $package->title,
        ];
    }

    private static function suggestFromCatalog(TourPackage $package): ?array
    {
        $departureCity = trim((string) $package->departure_city);
        $destName = is_array($package->destinations)
            ? trim((string) ($package->destinations[0]['name'] ?? ''))
            : '';

        if ($departureCity === '' || $destName === '') {
            return null;
        }

        $departure = config("tour_train_hubs.departure.{$departureCity}");
        $hub = config("tour_train_hubs.destination_hub.{$destName}");

        if ($departure === null || $hub === null) {
            return null;
        }

        $fromCode = $departure['code'] ?? '';
        $toCode = $hub['code'] ?? '';
        if ($fromCode === '' || $toCode === '' || $fromCode === $toCode) {
            return null;
        }

        $fromName = $departure['name'] ?? $departureCity;
        $toName = $hub['name'] ?? $destName;

        return [
            'title' => self::defaultTitle($fromName, $toName, $fromCode, $toCode),
            'from_code' => $fromCode,
            'to_code' => $toCode,
            'from_label' => "{$fromName} ({$fromCode})",
            'to_label' => "{$toName} ({$toCode})",
            'train_class' => '',
            'transfer_note' => $hub['transfer'] ?? null,
            'package_slug' => $package->slug,
            'package_title' => $package->title,
        ];
    }

    private static function defaultTitle(string $fromLabel, string $toLabel, string $fromCode, string $toCode): string
    {
        $from = $fromLabel !== '' ? $fromLabel : $fromCode;
        $to = $toLabel !== '' ? $toLabel : $toCode;

        return "{$from} → {$to} by train";
    }
}