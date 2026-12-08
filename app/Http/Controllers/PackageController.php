<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\TourPackage;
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

        return view('packages.index', compact('packages', 'categories', 'filterBounds', 'departureCities'));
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

        return view('packages.show', compact('package', 'related', 'trainCombo'));
    }
}