<?php

namespace App\Support;

use App\Models\SiteSetting;

class PaymentSettings
{
    public static function enabled(): bool
    {
        $fromDb = SiteSetting::getValue('payments_enabled');
        if ($fromDb === '1') {
            return true;
        }
        if ($fromDb === '0') {
            return false;
        }

        return (bool) config('payments.enabled', false);
    }

    public static function gateway(): string
    {
        return (string) config('payments.gateway', 'razorpay');
    }

    public static function razorpayConfigured(): bool
    {
        return (string) config('payments.razorpay.key_id') !== ''
            && (string) config('payments.razorpay.key_secret') !== '';
    }

    public static function isOperational(): bool
    {
        if (! self::enabled()) {
            return false;
        }

        return match (self::gateway()) {
            'razorpay' => self::razorpayConfigured(),
            'payu' => false,
            default => false,
        };
    }
}