<?php

namespace App\Http\Controllers;

use App\Models\TransferRoute;
use App\Services\TransferQuoteService;
use App\Support\SeoMeta;
use App\Support\TransferSettings;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TransferController extends Controller
{
    public function index(Request $request)
    {
        $routes = TransferRoute::query()
            ->with('fares')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('from_place')
            ->get();

        $regions = $routes->pluck('region')->filter()->unique()->values();

        $seo = new SeoMeta(
            title: 'Cab & tempo transfers — '.config('app.name'),
            description: 'Instant quotes for Sedan, Innova and Tempo Traveller — Chandigarh, Delhi, Pathankot to Manali, Dharamshala and hill stations.',
            canonical: route('transfers.index'),
            ogImage: asset('images/tours/hero-india.jpg'),
        );

        return view('transfers.index', [
            'routes' => $routes,
            'regions' => $regions,
            'vehicleTypes' => TransferSettings::vehicleTypes(),
            'selectedRouteId' => $request->integer('route') ?: null,
            'seo' => $seo,
        ]);
    }

    public function quote(Request $request, TransferQuoteService $quotes): JsonResponse
    {
        if (! TransferSettings::enabled()) {
            return response()->json(['valid' => false, 'message' => 'Transfers disabled.'], 403);
        }

        $validated = $request->validate([
            'transfer_route_id' => 'required|integer|exists:transfer_routes,id',
            'vehicle_type' => 'required|string|max:20',
            'trip_type' => 'nullable|in:one_way,round_trip',
        ]);

        $result = $quotes->quote(
            (int) $validated['transfer_route_id'],
            $validated['vehicle_type'],
            $validated['trip_type'] ?? 'one_way',
        );

        if (! $result['valid']) {
            return response()->json(['valid' => false, 'message' => $result['message']], 422);
        }

        return response()->json([
            'valid' => true,
            'message' => $result['message'],
            'amount' => $result['amount'],
            'formatted_amount' => '₹'.number_format((float) $result['amount'], 0),
            'route_label' => $result['route']?->routeLabel(),
            'vehicle_type' => $result['vehicle_type'],
            'trip_type' => $result['trip_type'],
        ]);
    }
}