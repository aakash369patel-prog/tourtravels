<?php

namespace App\Support;

use App\Models\SiteSetting;

class CustomerAccountSettings
{
    public static function enabled(): bool
    {
        $fromDb = SiteSetting::getValue('customer_accounts_enabled');
        if ($fromDb === '1') {
            return true;
        }
        if ($fromDb === '0') {
            return false;
        }

        return (bool) config('customer_accounts.enabled', true);
    }

    /**
     * @return array<string, string>
     */
    public static function inquiryStatusLabels(): array
    {
        return config('customer_accounts.inquiry_statuses', []);
    }

    public static function inquiryStatusLabel(string $status): string
    {
        return self::inquiryStatusLabels()[$status] ?? ucfirst($status);
    }
}