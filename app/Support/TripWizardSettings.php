<?php

namespace App\Support;

use App\Models\SiteSetting;

class TripWizardSettings
{
    public static function enabled(): bool
    {
        $fromDb = SiteSetting::getValue('trip_wizard_enabled');
        if ($fromDb === '1') {
            return true;
        }
        if ($fromDb === '0') {
            return false;
        }

        return (bool) config('trip_wizard.enabled', true);
    }

    /**
     * @return array<int, array{label: string, hint: string}>
     */
    public static function hotelStars(): array
    {
        return config('trip_wizard.hotel_stars', []);
    }

    public static function extrasPercent(): int
    {
        return max(0, min(50, (int) config('trip_wizard.extras_percent', 15)));
    }
}