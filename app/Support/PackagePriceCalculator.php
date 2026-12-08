<?php

namespace App\Support;

use App\Models\Coupon;
use App\Models\TourPackage;

class PackagePriceCalculator
{
    /**
     * @param  list<string>  $addonSlugs
     * @return array{
     *   adults: int,
     *   children: int,
     *   travelers: int,
     *   estimated_total: float,
     *   advance_amount: float,
     *   balance_due: float,
     *   subtotal_before_coupon: float,
     *   coupon_code: ?string,
     *   coupon_discount: float,
     *   line_items: list<array{label: string, qty: int, unit: float, total: float}>,
     * }
     */
    public static function calculate(TourPackage $package, int $adults, int $children, array $addonSlugs = [], ?Coupon $coupon = null, ?float $overrideAdultUnitPrice = null): array
    {
        $adults = max(1, min(20, $adults));
        $children = max(0, min(20, $children));
        $travelers = $adults + $children;

        $adultPrice = $overrideAdultUnitPrice ?? (float) $package->price_discounted;
        $childPrice = round($adultPrice * ((int) ($package->child_price_percent ?? 70) / 100));
        $lines = [];
        $base = 0.0;

        if ($package->usesPerCouplePricing()) {
            $units = max(1, (int) ceil($adults / 2));
            $coupleTotal = $adultPrice * $units;
            $base += $coupleTotal;
            $lines[] = [
                'label' => 'Package ('.$package->price_unit.') × '.$units.' unit(s)',
                'qty' => $units,
                'unit' => $adultPrice,
                'total' => $coupleTotal,
            ];
        } else {
            if ($adults > 0) {
                $lineTotal = $adultPrice * $adults;
                $base += $lineTotal;
                $lines[] = [
                    'label' => 'Adults',
                    'qty' => $adults,
                    'unit' => $adultPrice,
                    'total' => $lineTotal,
                ];
            }
        }

        if ($children > 0) {
            $childTotal = $childPrice * $children;
            $base += $childTotal;
            $lines[] = [
                'label' => 'Children (5–11)',
                'qty' => $children,
                'unit' => $childPrice,
                'total' => $childTotal,
            ];
        }

        $addonTotal = 0.0;
        $available = collect($package->price_addons ?? [])->keyBy('slug');
        foreach ($addonSlugs as $slug) {
            $addon = $available->get($slug);
            if (! $addon) {
                continue;
            }
            $price = (float) ($addon['price'] ?? 0);
            $billing = $addon['billing'] ?? 'per_person';
            $qty = $billing === 'per_booking' ? 1 : $travelers;
            $lineTotal = $price * $qty;
            $addonTotal += $lineTotal;
            $lines[] = [
                'label' => (string) ($addon['label'] ?? 'Add-on'),
                'qty' => $qty,
                'unit' => $price,
                'total' => $lineTotal,
            ];
        }

        $subtotal = round($base + $addonTotal, 2);
        $couponDiscount = 0.0;
        $couponCode = null;

        if ($coupon && $coupon->isCurrentlyValid() && $coupon->appliesToPackage($package)) {
            $couponDiscount = $coupon->computeDiscount($subtotal);
            if ($couponDiscount > 0) {
                $couponCode = $coupon->code;
                $lines[] = [
                    'label' => 'Promo '.$coupon->code,
                    'qty' => 1,
                    'unit' => -$couponDiscount,
                    'total' => -$couponDiscount,
                ];
            }
        }

        $estimatedTotal = max(0, round($subtotal - $couponDiscount, 2));
        $advance = self::resolveAdvanceAmount($package, $estimatedTotal);
        $balance = max(0, round($estimatedTotal - $advance, 2));

        return [
            'adults' => $adults,
            'children' => $children,
            'travelers' => $travelers,
            'subtotal_before_coupon' => $subtotal,
            'coupon_code' => $couponCode,
            'coupon_discount' => $couponDiscount,
            'estimated_total' => $estimatedTotal,
            'advance_amount' => $advance,
            'balance_due' => $balance,
            'line_items' => $lines,
        ];
    }

    public static function resolveAdvanceAmount(TourPackage $package, float $estimatedTotal): float
    {
        if ($package->book_advance_amount !== null && (float) $package->book_advance_amount > 0) {
            return round(min((float) $package->book_advance_amount, $estimatedTotal), 2);
        }

        $percent = max(1, min(100, (int) config('payments.advance_fallback_percent', 30)));
        $amount = round($estimatedTotal * ($percent / 100), 2);

        return max(100, min($amount, $estimatedTotal));
    }
}