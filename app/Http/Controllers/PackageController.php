<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\TourPackage;
use Illuminate\Http\Request;

class PackageController extends Controller
{
    public function index(Request $request)
    {
        $query = TourPackage::query()->with('category')->where('is_active', true);

        if ($request->filled('category')) {
            $query->whereHas('category', fn ($q) => $q->where('slug', $request->category));
        }

        if ($request->filled('section')) {
            $query->where('section_tag', $request->section);
        }

        if ($request->filled('q')) {
            $search = $request->q;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('departure_city', 'like', "%{$search}%");
            });
        }

        $packages = $query->orderBy('sort_order')->paginate(12)->withQueryString();
        $categories = Category::query()->where('is_active', true)->orderBy('sort_order')->get();

        return view('packages.index', compact('packages', 'categories'));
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

        return view('packages.show', compact('package', 'related'));
    }
}