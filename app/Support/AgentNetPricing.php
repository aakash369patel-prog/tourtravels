<?php

namespace App\Support;

use App\Models\AgentPackageRate;
use App\Models\TourPackage;
use App\Models\User;

class AgentNetPricing
{
    public static function commissionPercent(User $agent): float
    {
        if ($agent->commission_percent !== null) {
            return (float) $agent->commission_percent;
        }

        return (float) config('agents.default_commission_percent', 10);
    }

    public static function retailUnitPrice(TourPackage $package): float
    {
        return (float) $package->price_discounted;
    }

    public static function netUnitPrice(User $agent, TourPackage $package): float
    {
        $override = AgentPackageRate::query()
            ->where('user_id', $agent->id)
            ->where('tour_package_id', $package->id)
            ->value('net_unit_price');

        if ($override !== null) {
            return (float) $override;
        }

        $retail = self::retailUnitPrice($package);
        $extra = $package->b2b_extra_discount_percent;

        if ($extra === null) {
            $extra = (int) config('agents.default_net_discount_percent', 8);
        }

        $extra = max(0, min(50, (int) $extra));

        return round($retail * (1 - ($extra / 100)), 2);
    }

    /**
     * @return array{
     *   retail_unit: float,
     *   net_unit: float,
     *   commission_percent: float,
     *   retail_total: float,
     *   net_total: float,
     *   commission_amount: float,
     *   savings_total: float,
     *   adults: int,
     *   children: int,
     * }
     */
    public static function quote(User $agent, TourPackage $package, int $adults, int $children = 0): array
    {
        $retailQuote = PackagePriceCalculator::calculate($package, $adults, $children);
        $netUnit = self::netUnitPrice($agent, $package);
        $netQuote = PackagePriceCalculator::calculate($package, $adults, $children, [], null, $netUnit);

        $commissionPercent = self::commissionPercent($agent);
        $netTotal = (float) $netQuote['estimated_total'];
        $retailTotal = (float) $retailQuote['estimated_total'];
        $commission = round($netTotal * ($commissionPercent / 100), 2);

        return [
            'retail_unit' => self::retailUnitPrice($package),
            'net_unit' => $netUnit,
            'commission_percent' => $commissionPercent,
            'retail_total' => $retailTotal,
            'net_total' => $netTotal,
            'commission_amount' => $commission,
            'savings_total' => max(0, round($retailTotal - $netTotal, 2)),
            'adults' => $retailQuote['adults'],
            'children' => $retailQuote['children'],
        ];
    }
}