<?php

namespace Database\Seeders;

use App\Models\TransferRoute;
use App\Models\TransferRouteFare;
use Illuminate\Database\Seeder;

class TransferRouteSeeder extends Seeder
{
    public function run(): void
    {
        $routes = [
            [
                'from' => 'Chandigarh', 'to' => 'Manali', 'region' => 'Himachal', 'km' => 310, 'duration' => '~8–9 hrs',
                'fares' => ['sedan' => [5500, 10500], 'innova' => [7500, 14000], 'tempo' => [14000, 26000]],
            ],
            [
                'from' => 'Delhi', 'to' => 'Manali', 'region' => 'Himachal', 'km' => 540, 'duration' => '~12–13 hrs',
                'fares' => ['sedan' => [9500, 18000], 'innova' => [12500, 23500], 'tempo' => [22000, 40000]],
            ],
            [
                'from' => 'Pathankot', 'to' => 'Dharamshala', 'region' => 'Himachal', 'km' => 90, 'duration' => '~3 hrs', 'airport' => true,
                'fares' => ['sedan' => [2800, 5200], 'innova' => [3800, 7000], 'tempo' => [6500, 12000]],
            ],
            [
                'from' => 'Chandigarh', 'to' => 'Shimla', 'region' => 'Himachal', 'km' => 115, 'duration' => '~4 hrs',
                'fares' => ['sedan' => [3200, 6000], 'innova' => [4200, 7800], 'tempo' => [7500, 14000]],
            ],
            [
                'from' => 'Delhi IGI Airport', 'to' => 'Manali', 'region' => 'Himachal', 'km' => 550, 'duration' => '~12 hrs', 'airport' => true,
                'fares' => ['sedan' => [9800, 18500], 'innova' => [12800, 24000], 'tempo' => [22500, 41000]],
            ],
        ];

        foreach ($routes as $i => $row) {
            $route = TransferRoute::query()->updateOrCreate(
                ['slug' => \Illuminate\Support\Str::slug($row['from'].'-to-'.$row['to'])],
                [
                    'from_place' => $row['from'],
                    'to_place' => $row['to'],
                    'region' => $row['region'],
                    'is_airport_route' => $row['airport'] ?? false,
                    'distance_km' => $row['km'],
                    'duration_hint' => $row['duration'],
                    'is_active' => true,
                    'sort_order' => $i,
                ],
            );

            foreach ($row['fares'] as $vehicle => [$ow, $rt]) {
                TransferRouteFare::query()->updateOrCreate(
                    ['transfer_route_id' => $route->id, 'vehicle_type' => $vehicle],
                    [
                        'price_one_way' => $ow,
                        'price_round_trip' => $rt,
                        'max_passengers' => match ($vehicle) {
                            'sedan' => 4,
                            'innova' => 6,
                            default => 12,
                        },
                    ],
                );
            }
        }
    }
}