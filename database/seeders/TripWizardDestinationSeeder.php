<?php

namespace Database\Seeders;

use App\Models\TripWizardDestination;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class TripWizardDestinationSeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            ['Manali', 'Himachal', 'Solang, Rohtang & old Manali', 3200, 5200, 9500, 3],
            ['Dharamshala', 'Himachal', 'McLeod Ganj & Tibetan culture', 2800, 4500, 8200, 2],
            ['Shimla', 'Himachal', 'Mall Road & Kufri day trip', 3000, 4800, 8800, 2],
            ['Dalhousie', 'Himachal', 'Khajjiar meadows', 2900, 4600, 8000, 2],
            ['Kasol', 'Himachal', 'Parvati Valley', 2700, 4200, 7500, 2],
            ['Spiti', 'Himachal', 'Tabo, Kaza & monasteries', 3800, 6200, 11000, 4],
        ];

        foreach ($rows as $i => [$name, $region, $sub, $p3, $p4, $p5, $defaultNights]) {
            TripWizardDestination::query()->updateOrCreate(
                ['slug' => Str::slug($name)],
                [
                    'name' => $name,
                    'region' => $region,
                    'subtitle' => $sub,
                    'price_per_night_3star' => $p3,
                    'price_per_night_4star' => $p4,
                    'price_per_night_5star' => $p5,
                    'default_nights' => $defaultNights,
                    'min_nights' => 1,
                    'is_active' => true,
                    'sort_order' => $i,
                ],
            );
        }
    }
}