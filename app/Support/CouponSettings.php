<?php

namespace App\Support;

use App\Models\SiteSetting;

class CouponSettings
{
    public static function enabled(): bool
    {
        $fromDb = SiteSetting::getValue('coupons_enabled');
        if ($fromDb === '1') {
            return true;
        }
        if ($fromDb === '0') {
            return false;
        }

        return (bool) config('coupons.enabled', true);
    }
}