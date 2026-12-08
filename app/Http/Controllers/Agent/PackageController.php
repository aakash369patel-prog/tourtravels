<?php

namespace App\Http\Controllers\Agent;

use App\Http\Controllers\Controller;
use App\Models\TourPackage;
use App\Support\AgentNetPricing;
use App\Support\TourPackageListingQuery;
use Illuminate\Http\Request;

class PackageController extends Controller
{
    public function index(Request $request)
    {
        $agent = $request->user();

        $listing = new TourPackageListingQuery($request);
        $query = $listing->apply($listing->applySort($listing->baseQuery()));

        $packages = $query->paginate(12)->withQueryString()->through(function (TourPackage $package) use ($agent) {
            $package->setAttribute('agent_retail_unit', AgentNetPricing::retailUnitPrice($package));
            $package->setAttribute('agent_net_unit', AgentNetPricing::netUnitPrice($agent, $package));
            $package->setAttribute('agent_commission_percent', AgentNetPricing::commissionPercent($agent));

            return $package;
        });

        $categories = \App\Models\Category::query()->where('is_active', true)->orderBy('sort_order')->get();

        return view('agent.packages.index', compact('packages', 'categories', 'agent'));
    }
}