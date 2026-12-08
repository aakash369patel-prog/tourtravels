<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\TourPackage;
use App\Support\CouponSettings;
use App\Support\CustomerAccountSettings;
use App\Support\PaymentSettings;
use App\Support\SeoMeta;
use App\Support\TourPackageListingQuery;
use App\Support\TourTrainCombo;
use Illuminate\Http\Request;

class PackageController extends Controller
{
    public function index(Request $request)
    {
        $listing = new TourPackageListingQuery($request);

        $query = $listing->baseQuery();
        $query = $listing->apply($query);
        $query = $listing->applySort($query);

        $packages = $query->paginate(12)->withQueryString();
        $categories = Category::query()->where('is_active', true)->orderBy('sort_order')->get();
        $filterBounds = TourPackageListingQuery::bounds();
        $departureCities = TourPackageListingQuery::departureCities();

        $categoryName = null;
        if ($request->filled('category')) {
            $categoryName = $categories->firstWhere('slug', $request->category)?->name;
        }
        $seo = SeoMeta::forPackagesIndex($categoryName);

        return view('packages.index', compact('packages', 'categories', 'filterBounds', 'departureCities', 'seo'));
    }

    public function show(string $slug)
    {
        $package = TourPackage::query()
            ->with('category')
            ->where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        $related = TourPackage::query()
            ->with('category')
            ->where('category_id', $package->category_id)
            ->where('id', '!=', $package->id)
            ->where('is_active', true)
            ->limit(4)
            ->get();

        $trainCombo = TourTrainCombo::forPackage($package);

        $reviews = $package->approvedReviews()->latest()->limit(12)->get();
        $reviewAverage = $package->averageRating();
        $reviewCount = $package->approvedReviewsCount();

        $seo = SeoMeta::forPackage($package);

        $paymentsEnabled = PaymentSettings::isOperational();
        $customerCanPay = $paymentsEnabled && auth()->check() && ! auth()->user()->is_admin;

        $customerAccountsEnabled = CustomerAccountSettings::enabled();
        $inWishlist = $customerAccountsEnabled
            && auth()->check()
            && ! auth()->user()->is_admin
            && auth()->user()->hasWishlisted($package);

        $couponsEnabled = CouponSettings::enabled();
        $prefillCouponCode = $couponsEnabled ? request()->query('coupon', '') : '';

        return view('packages.show', compact(
            'package',
            'related',
            'trainCombo',
            'seo',
            'reviews',
            'reviewAverage',
            'reviewCount',
            'paymentsEnabled',
            'customerCanPay',
            'customerAccountsEnabled',
            'inWishlist',
            'couponsEnabled',
            'prefillCouponCode',
        ));
    }
}