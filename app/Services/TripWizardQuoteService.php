<?php

namespace App\Services;

use App\Models\TripWizardDestination;
use App\Support\TripWizardSettings;

class TripWizardQuoteService
{
    /**
     * @param  list<array{destination_id: int, nights: int}>  $stops
     * @return array{
     *   valid: bool,
     *   message: string,
     *   hotel_subtotal: float,
     *   extras_amount: float,
     *   estimated_total: float,
     *   total_nights: int,
     *   rooms: int,
     *   line_items: list<array{destination: string, nights: int, rate: float, subtotal: float}>,
     *   itinerary: list<array{destination_id: int, name: string, nights: int}>,
     * }
     */
    public function quote(array $stops, int $hotelStar, int $travelers): array
    {
        if (! TripWizardSettings::enabled()) {
            return $this->fail('Trip planner is not available.');
        }

        if ($stops === []) {
            return $this->fail('Add at least one destination.');
        }

        $hotelStar = max(3, min(5, $hotelStar));
        $travelers = max(1, min(20, $travelers));
        $rooms = max(1, (int) ceil($travelers / 2));

        $lineItems = [];
        $itinerary = [];
        $hotelSubtotal = 0.0;
        $totalNights = 0;

        foreach ($stops as $stop) {
            $destId = (int) ($stop['destination_id'] ?? 0);
            $nights = max(1, min(30, (int) ($stop['nights'] ?? 1));

            $destination = TripWizardDestination::query()
                ->where('is_active', true)
                ->find($destId);

            if (! $destination) {
                return $this->fail('One or more destinations are invalid.');
            }

            if ($nights < (int) $destination->min_nights) {
                return $this->fail($destination->name.' requires at least '.$destination->min_nights.' night(s).');
            }

            $rate = $destination->pricePerNightForStar($hotelStar);
            $lineTotal = round($rate * $nights * $rooms, 2);
            $hotelSubtotal += $lineTotal;
            $totalNights += $nights;

            $lineItems[] = [
                'destination' => $destination->name,
                'nights' => $nights,
                'rate' => $rate,
                'subtotal' => $lineTotal,
            ];

            $itinerary[] = [
                'destination_id' => $destination->id,
                'name' => $destination->name,
                'nights' => $nights,
            ];
        }

        $extrasPercent = TripWizardSettings::extrasPercent();
        $extras = round($hotelSubtotal * ($extrasPercent / 100), 2);
        $total = round($hotelSubtotal + $extras, 2);

        return [
            'valid' => true,
            'message' => 'Estimated custom trip · '.$totalNights.' night(s) · '.$rooms.' room(s)',
            'hotel_subtotal' => round($hotelSubtotal, 2),
            'extras_amount' => $extras,
            'estimated_total' => $total,
            'total_nights' => $totalNights,
            'rooms' => $rooms,
            'line_items' => $lineItems,
            'itinerary' => $itinerary,
        ];
    }

    /**
     * @return array{valid: bool, message: string, hotel_subtotal: float, extras_amount: float, estimated_total: float, total_nights: int, rooms: int, line_items: list<array{destination: string, nights: int, rate: float, subtotal: float}>, itinerary: list<array{destination_id: int, name: string, nights: int}>}
     */
    private function fail(string $message): array
    {
        return [
            'valid' => false,
            'message' => $message,
            'hotel_subtotal' => 0,
            'extras_amount' => 0,
            'estimated_total' => 0,
            'total_nights' => 0,
            'rooms' => 0,
            'line_items' => [],
            'itinerary' => [],
        ];
    }
}