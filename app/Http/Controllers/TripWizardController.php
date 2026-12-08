<?php

namespace App\Http\Controllers;

use App\Models\TripWizardDestination;
use App\Services\TripWizardQuoteService;
use App\Support\SeoMeta;
use App\Support\TripWizardSettings;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TripWizardController extends Controller
{
    public function index()
    {
        $destinations = TripWizardDestination::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        $seo = new SeoMeta(
            title: 'Build your trip — '.config('app.name'),
            description: 'Pick Himachal and India destinations, nights, and hotel category for an instant custom tour estimate — send to our team to finalize.',
            canonical: route('trip-wizard.index'),
            ogImage: asset('images/tours/hero-india.jpg'),
        );

        return view('trip-wizard.index', [
            'destinations' => $destinations,
            'hotelStars' => TripWizardSettings::hotelStars(),
            'extrasPercent' => TripWizardSettings::extrasPercent(),
            'seo' => $seo,
        ]);
    }

    public function quote(Request $request, TripWizardQuoteService $quotes): JsonResponse
    {
        if (! TripWizardSettings::enabled()) {
            return response()->json(['valid' => false, 'message' => 'Trip planner disabled.'], 403);
        }

        $validated = $request->validate([
            'stops' => 'required|array|min:1|max:8',
            'stops.*.destination_id' => 'required|integer|exists:trip_wizard_destinations,id',
            'stops.*.nights' => 'required|integer|min:1|max:30',
            'hotel_star' => 'required|integer|in:3,4,5',
            'travelers_count' => 'required|integer|min:1|max:20',
        ]);

        $result = $quotes->quote(
            $validated['stops'],
            (int) $validated['hotel_star'],
            (int) $validated['travelers_count'],
        );

        if (! $result['valid']) {
            return response()->json(['valid' => false, 'message' => $result['message']], 422);
        }

        return response()->json([
            'valid' => true,
            'message' => $result['message'],
            'hotel_subtotal' => $result['hotel_subtotal'],
            'extras_amount' => $result['extras_amount'],
            'extras_percent' => TripWizardSettings::extrasPercent(),
            'estimated_total' => $result['estimated_total'],
            'formatted_total' => '₹'.number_format($result['estimated_total'], 0),
            'total_nights' => $result['total_nights'],
            'rooms' => $result['rooms'],
            'line_items' => $result['line_items'],
            'itinerary' => $result['itinerary'],
        ]);
    }
}