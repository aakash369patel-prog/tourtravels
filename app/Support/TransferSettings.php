<?php

namespace App\Support;

use App\Models\SiteSetting;

class TransferSettings
{
    public static function enabled(): bool
    {
        $fromDb = SiteSetting::getValue('transfers_enabled');
        if ($fromDb === '1') {
            return true;
        }
        if ($fromDb === '0') {
            return false;
        }

        return (bool) config('transfers.enabled', true);
    }

    /**
     * @return array<string, array{label: string, seats: string, icon: string}>
     */
    public static function vehicleTypes(): array
    {
        return config('transfers.vehicle_types', []);
    }

    public static function vehicleLabel(string $type): string
    {
        return self::vehicleTypes()[$type]['label'] ?? ucfirst($type);
    }
}