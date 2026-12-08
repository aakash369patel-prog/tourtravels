<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\TourPackage;
use App\Support\CustomerAccountSettings;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    public function toggle(Request $request, TourPackage $package): RedirectResponse
    {
        abort_unless(CustomerAccountSettings::enabled(), 404);

        $user = $request->user();

        if ($user->wishlistedPackages()->where('tour_package_id', $package->id)->exists()) {
            $user->wishlistedPackages()->detach($package->id);
            $message = 'Removed from wishlist.';
        } else {
            $user->wishlistedPackages()->attach($package->id);
            $message = 'Saved to wishlist.';
        }

        return back()->with('success', $message);
    }

    public function destroy(Request $request, TourPackage $package): RedirectResponse
    {
        abort_unless(CustomerAccountSettings::enabled(), 404);

        $request->user()->wishlistedPackages()->detach($package->id);

        return back()->with('success', 'Removed from wishlist.');
    }
}