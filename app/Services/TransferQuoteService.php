<?php

namespace App\Services;

use App\Models\TransferRoute;
use App\Support\TransferSettings;

class TransferQuoteService
{
    /**
     * @return array{valid: bool, message: string, amount: ?float, route: ?TransferRoute, vehicle_type: ?string, trip_type: ?string}
     */
    public function quote(int $routeId, string $vehicleType, string $tripType = 'one_way'): array
    {
        if (! TransferSettings::enabled()) {
            return $this->fail('Transfers are not available.');
        }

        $tripType = $tripType === 'round_trip' ? 'round_trip' : 'one_way';
        $vehicleType = strtolower($vehicleType);

        if (! array_key_exists($vehicleType, TransferSettings::vehicleTypes())) {
            return $this->fail('Invalid vehicle type.');
        }

        $route = TransferRoute::query()
            ->with('fares')
            ->where('is_active', true)
            ->find($routeId);

        if (! $route) {
            return $this->fail('Route not found.');
        }

        $fare = $route->fareFor($vehicleType);
        if (! $fare) {
            return $this->fail('No fare configured for this vehicle on this route.');
        }

        $amount = $fare->priceForTrip($tripType);
        $label = TransferSettings::vehicleLabel($vehicleType);

        return [
            'valid' => true,
            'message' => $route->routeLabel().' · '.$label.' · '.($tripType === 'round_trip' ? 'Round trip' : 'One way'),
            'amount' => $amount,
            'route' => $route,
            'vehicle_type' => $vehicleType,
            'trip_type' => $tripType,
        ];
    }

    /**
     * @return array{valid: bool, message: string, amount: ?float, route: ?TransferRoute, vehicle_type: ?string, trip_type: ?string}
     */
    private function fail(string $message): array
    {
        return [
            'valid' => false,
            'message' => $message,
            'amount' => null,
            'route' => null,
            'vehicle_type' => null,
            'trip_type' => null,
        ];
    }
}