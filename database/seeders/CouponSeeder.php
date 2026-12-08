<?php

namespace Database\Seeders;

use App\Models\Coupon;
use App\Models\TourPackage;
use Illuminate\Database\Seeder;

class CouponSeeder extends Seeder
{
    public function run(): void
    {
        $featured = TourPackage::query()->where('is_active', true)->orderByDesc('discount_percent')->first();

        Coupon::query()->updateOrCreate(
            ['code' => 'JPTRIP10'],
            [
                'title' => 'Flat 10% off your quote',
                'description' => 'Applies to estimated package total on enquiry and advance payment.',
                'discount_type' => Coupon::TYPE_PERCENT,
                'discount_value' => 10,
                'max_discount_amount' => 5000,
                'min_order_amount' => 15000,
                'scope' => Coupon::SCOPE_ALL,
                'starts_at' => now()->startOfDay(),
                'ends_at' => now()->addMonths(2)->endOfDay(),
                'usage_limit' => 500,
                'is_active' => true,
                'is_flash_sale' => true,
            ],
        );

        if ($featured) {
            Coupon::query()->updateOrCreate(
                ['code' => 'FLASH'.strtoupper(substr($featured->slug, 0, 6))],
                [
                    'title' => 'Flash deal — '.$featured->title,
                    'discount_type' => Coupon::TYPE_FIXED,
                    'discount_value' => 2000,
                    'min_order_amount' => 25000,
                    'scope' => Coupon::SCOPE_PACKAGE,
                    'tour_package_id' => $featured->id,
                    'starts_at' => now(),
                    'ends_at' => now()->addDays(14),
                    'usage_limit' => 50,
                    'is_active' => true,
                    'is_flash_sale' => true,
                ],
            );
        }
    }
}