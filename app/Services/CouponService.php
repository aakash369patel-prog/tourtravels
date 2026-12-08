<?php

namespace App\Services;

use App\Models\Coupon;
use App\Models\TourPackage;
use App\Support\CouponSettings;
use App\Support\PackagePriceCalculator;

class CouponService
{
    /**
     * @param  list<string>  $addonSlugs
     * @return array{
     *   valid: bool,
     *   message: string,
     *   coupon: ?Coupon,
     *   quote: ?array<string, mixed>,
     * }
     */
    public function validateForPackage(
        string $rawCode,
        TourPackage $package,
        int $adults,
        int $children,
        array $addonSlugs = [],
    ): array {
        if (! CouponSettings::enabled()) {
            return $this->fail('Promo codes are not available right now.');
        }

        $code = Coupon::normalizeCode($rawCode);
        if ($code === '') {
            return $this->fail('Enter a promo code.');
        }

        $coupon = Coupon::query()->where('code', $code)->first();
        if (! $coupon) {
            return $this->fail('This promo code is not valid.');
        }

        if (! $coupon->isCurrentlyValid()) {
            return $this->fail('This promo code has expired or is no longer active.');
        }

        if (! $coupon->appliesToPackage($package)) {
            return $this->fail('This code does not apply to this package.');
        }

        $quote = PackagePriceCalculator::calculate($package, $adults, $children, $addonSlugs, $coupon);
        if ($quote['coupon_discount'] <= 0) {
            return $this->fail('Order does not meet the minimum amount for this code.');
        }

        return [
            'valid' => true,
            'message' => $coupon->title.' applied — you save ₹'.number_format($quote['coupon_discount'], 0),
            'coupon' => $coupon,
            'quote' => $quote,
        ];
    }

    public function findCoupon(?string $rawCode): ?Coupon
    {
        if ($rawCode === null || trim($rawCode) === '') {
            return null;
        }

        $code = Coupon::normalizeCode($rawCode);

        return Coupon::query()->where('code', $code)->first();
    }

    public function incrementUsage(Coupon $coupon): void
    {
        $coupon->increment('times_used');
    }

    /**
     * @return array{valid: bool, message: string, coupon: ?Coupon, quote: ?array<string, mixed>}
     */
    private function fail(string $message): array
    {
        return [
            'valid' => false,
            'message' => $message,
            'coupon' => null,
            'quote' => null,
        ];
    }
}