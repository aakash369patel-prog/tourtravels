<?php

namespace Database\Seeders;

use App\Models\Banner;
use App\Models\Category;
use App\Models\TourPackage;
use App\Support\TourImageUrls;
use Illuminate\Database\Seeder;

class TourImageSeeder extends Seeder
{
    public function run(): void
    {
        foreach (TourImageUrls::categories() as $slug => $path) {
            Category::query()->where('slug', $slug)->update(['image' => $path]);
        }

        foreach (TourImageUrls::packages() as $slug => $path) {
            TourPackage::query()->where('slug', $slug)->update(['image' => $path]);
        }

        Banner::query()
            ->where('title', 'Offers to Inspire You')
            ->update(['image' => 'images/tours/banner-offers.jpg']);
    }
}