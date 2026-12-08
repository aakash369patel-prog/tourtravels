<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\TourPackage;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function __invoke(): Response
    {
        $urls = [
            ['loc' => route('home'), 'priority' => '1.0', 'changefreq' => 'weekly'],
            ['loc' => route('packages.index'), 'priority' => '0.9', 'changefreq' => 'daily'],
            ['loc' => route('destinations.index'), 'priority' => '0.8', 'changefreq' => 'weekly'],
            ['loc' => route('trains.index'), 'priority' => '0.7', 'changefreq' => 'weekly'],
            ['loc' => route('trains.pnr'), 'priority' => '0.5', 'changefreq' => 'monthly'],
        ];

        TourPackage::query()
            ->where('is_active', true)
            ->orderBy('updated_at', 'desc')
            ->each(function (TourPackage $package) use (&$urls) {
                $urls[] = [
                    'loc' => route('packages.show', $package->slug),
                    'lastmod' => $package->updated_at?->toAtomString(),
                    'priority' => '0.8',
                    'changefreq' => 'weekly',
                ];
            });

        Category::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->each(function (Category $category) use (&$urls) {
                $urls[] = [
                    'loc' => route('destinations.show', $category->slug),
                    'lastmod' => $category->updated_at?->toAtomString(),
                    'priority' => '0.7',
                    'changefreq' => 'monthly',
                ];
            });

        return response()
            ->view('sitemap.xml', ['urls' => $urls])
            ->header('Content-Type', 'application/xml');
    }
}