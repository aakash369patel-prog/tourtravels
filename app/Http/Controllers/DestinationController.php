<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\TourPackage;
use App\Support\SeoMeta;
use Illuminate\View\View;

class DestinationController extends Controller
{
    public function index(): View
    {
        $destinations = Category::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        return view('destinations.index', [
            'destinations' => $destinations,
            'seo' => SeoMeta::forDestinationsIndex(),
        ]);
    }

    public function show(string $slug): View
    {
        $destination = Category::query()
            ->where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        $packages = TourPackage::query()
            ->with('category')
            ->where('category_id', $destination->id)
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->limit(8)
            ->get();

        $reviews = $destination->approvedReviews()->with('tourPackage')->latest()->limit(8)->get();

        return view('destinations.show', [
            'destination' => $destination,
            'packages' => $packages,
            'reviews' => $reviews,
            'seo' => SeoMeta::forDestination($destination),
        ]);
    }
}