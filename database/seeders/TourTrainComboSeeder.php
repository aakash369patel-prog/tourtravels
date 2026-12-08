<?php

namespace Database\Seeders;

use App\Models\TourPackage;
use Illuminate\Database\Seeder;

class TourTrainComboSeeder extends Seeder
{
    public function run(): void
    {
        $presets = [
            'enchanting-manali' => [
                'enabled' => true,
                'title' => 'Delhi → Chandigarh by train + Manali tour',
                'from_code' => 'NDLS',
                'to_code' => 'CDG',
                'from_label' => 'New Delhi (NDLS)',
                'to_label' => 'Chandigarh (CDG)',
                'train_class' => '3A',
                'transfer_note' => 'Volvo / cab from Chandigarh to Manali is included in your package itinerary.',
            ],
            'manali-deluxe-honeymoon-ex-delhi' => [
                'enabled' => true,
                'title' => 'Honeymoon express: Delhi to Chandigarh',
                'from_code' => 'NDLS',
                'to_code' => 'CDG',
                'from_label' => 'New Delhi (NDLS)',
                'to_label' => 'Chandigarh (CDG)',
                'train_class' => '2A',
                'transfer_note' => 'Private transfer to Manali arranged after you reach Chandigarh.',
            ],
            'deluxe-golden-triangle-tour' => [
                'enabled' => true,
                'title' => 'Delhi → Agra Cantt for Golden Triangle',
                'from_code' => 'NDLS',
                'to_code' => 'AGC',
                'from_label' => 'New Delhi (NDLS)',
                'to_label' => 'Agra Cantt (AGC)',
                'train_class' => 'CC',
                'transfer_note' => 'Jaipur and return legs are covered by your tour coach as per itinerary.',
            ],
            'mesmerising-kashmir' => [
                'enabled' => true,
                'title' => 'Delhi → Jammu Tawi for Kashmir',
                'from_code' => 'NDLS',
                'to_code' => 'JAT',
                'from_label' => 'New Delhi (NDLS)',
                'to_label' => 'Jammu Tawi (JAT)',
                'train_class' => '3A',
                'transfer_note' => 'Scenic drive to Srinagar and valley sightseeing as per package.',
            ],
            'rishikesh-mussoorie-himalayan-escape' => [
                'enabled' => true,
                'title' => 'Delhi → Haridwar for hills tour',
                'from_code' => 'NDLS',
                'to_code' => 'HW',
                'from_label' => 'New Delhi (NDLS)',
                'to_label' => 'Haridwar (HW)',
                'train_class' => 'SL',
                'transfer_note' => 'Road transfers to Mussoorie & Rishikesh included.',
            ],
        ];

        foreach ($presets as $slug => $combo) {
            TourPackage::query()->where('slug', $slug)->update(['train_combo' => $combo]);
        }
    }
}