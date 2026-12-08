<?php

namespace App\Http\Controllers;

use App\Models\TourPackage;
use App\Services\CouponService;
use App\Support\CouponSettings;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CouponController extends Controller
{
    public function validateForPackage(Request $request, TourPackage $package, CouponService $coupons): JsonResponse
    {
        if (! CouponSettings::enabled()) {
            return response()->json(['valid' => false, 'message' => 'Promo codes are disabled.'], 403);
        }

        if (! $package->is_active) {
            return response()->json(['valid' => false, 'message' => 'Package not available.'], 404);
        }

        $validated = $request->validate([
            'code' => 'required|string|max:40',
            'adults' => 'required|integer|min:1|max:20',
            'children' => 'nullable|integer|min:0|max:20',
            'addons' => 'nullable|array',
            'addons.*' => 'string|max:80',
        ]);

        $addonSlugs = $validated['addons'] ?? [];
        $available = collect($package->price_addons ?? [])->pluck('slug')->all();
        $addonSlugs = array_values(array_intersect($addonSlugs, $available));

        $result = $coupons->validateForPackage(
            $validated['code'],
            $package,
            (int) $validated['adults'],
            (int) ($validated['children'] ?? 0),
            $addonSlugs,
        );

        if (! $result['valid']) {
            return response()->json([
                'valid' => false,
                'message' => $result['message'],
            ], 422);
        }

        $quote = $result['quote'];

        return response()->json([
            'valid' => true,
            'message' => $result['message'],
            'code' => $result['coupon']->code,
            'coupon_discount' => $quote['coupon_discount'],
            'subtotal' => $quote['subtotal_before_coupon'],
            'estimated_total' => $quote['estimated_total'],
            'advance_amount' => $quote['advance_amount'],
            'balance_due' => $quote['balance_due'],
        ]);
    }
}