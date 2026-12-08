<?php

namespace Database\Seeders;

use App\Models\TourPackage;
use Illuminate\Database\Seeder;

class RichPackageContentSeeder extends Seeder
{
    public function run(): void
    {
        $defaults = [
            'exclusions' => "Airfare / train fare unless mentioned\nPersonal expenses & tips\nLunch, dinner & beverages unless stated\nEntry fees to monuments (if any)\nTravel insurance",
            'hotel_category' => '3 Star Deluxe',
            'best_season' => 'Apr – Jun · Oct – Feb',
            'child_price_percent' => 70,
            'price_addons' => [
                ['slug' => 'private-cab-upgrade', 'label' => 'Private cab upgrade', 'price' => 2500, 'billing' => 'per_booking'],
                ['slug' => 'extra-night', 'label' => 'Extra night (twin sharing)', 'price' => 3500, 'billing' => 'per_person'],
            ],
        ];

        foreach (TourPackage::query()->cursor() as $package) {
            $dest = $package->destinations[0]['name'] ?? $package->departure_city ?? 'India';
            $days = [];
            for ($i = 1; $i <= max(1, (int) $package->duration_days); $i++) {
                if ($i === 1) {
                    $days[] = [
                        'day' => $i,
                        'title' => 'Arrival & welcome',
                        'body' => "Arrive in {$dest}, transfer to hotel, leisure time and local exploration.",
                    ];
                } elseif ($i === max(1, (int) $package->duration_days)) {
                    $days[] = [
                        'day' => $i,
                        'title' => 'Departure',
                        'body' => 'Breakfast, checkout and transfer for onward journey. Tour concludes.',
                    ];
                } else {
                    $days[] = [
                        'day' => $i,
                        'title' => 'Sightseeing day '.$i,
                        'body' => 'Full day guided sightseeing covering key attractions in and around '.$dest.'.',
                    ];
                }
            }

            $gallery = [];
            if ($package->image) {
                $gallery[] = $package->image;
            }

            $package->update([
                'exclusions' => $package->exclusions ?: $defaults['exclusions'],
                'hotel_category' => $package->hotel_category ?: $defaults['hotel_category'],
                'best_season' => $package->best_season ?: $defaults['best_season'],
                'map_query' => $package->map_query ?: ($dest.', India'),
                'gallery' => $package->gallery ?: ($gallery !== [] ? $gallery : null),
                'itinerary_days' => $package->itinerary_days ?: $days,
                'child_price_percent' => $package->child_price_percent ?: $defaults['child_price_percent'],
                'price_addons' => $package->price_addons ?: $defaults['price_addons'],
            ]);
        }
    }
}