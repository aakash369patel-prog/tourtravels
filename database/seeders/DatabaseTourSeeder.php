<?php

namespace Database\Seeders;

use App\Models\Banner;
use App\Models\Category;
use App\Models\SiteSetting;
use App\Models\TourPackage;
use App\Models\User;
use App\Support\TourImageUrls;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseTourSeeder extends Seeder
{
    public function run(): void
    {
        User::query()->updateOrCreate(
            ['email' => 'admin@tours.local'],
            [
                'name' => 'Admin',
                'password' => 'password',
                'is_admin' => true,
            ]
        );

        $settings = [
            'tagline' => "India's Fastest Growing Travel Booking Platform",
            'tour_phone' => '+91 7876468424',
            'hotel_phone' => '+91 6230210083',
            'transport_phone' => '+91 6230210059',
            'business_hours' => '10 AM - 07 PM',
            'address_manali' => 'Himalayan Shopping Arcade opposite Nagar Parishad, Manali',
            'address_dharamshala' => 'Depot Bazzar, Dharamshala',
            'booking_notify_email' => 'admin@tours.local',
        ];

        foreach ($settings as $key => $value) {
            SiteSetting::setValue($key, $value);
        }

        Banner::query()->updateOrCreate(
            ['title' => 'Offers to Inspire You'],
            [
                'subtitle' => 'Up to 40% OFF on selected domestic packages',
                'badge_text' => 'Up to 40% OFF',
                'image' => 'images/tours/banner-offers.jpg',
                'is_active' => true,
                'sort_order' => 1,
            ]
        );

        $categories = [
            ['name' => 'Himachal Pradesh', 'sort_order' => 1],
            ['name' => 'Rajasthan', 'sort_order' => 2],
            ['name' => 'Ladakh', 'sort_order' => 3],
            ['name' => 'Kashmir', 'sort_order' => 4],
            ['name' => 'Kerala', 'sort_order' => 5],
            ['name' => 'Uttarakhand', 'sort_order' => 6],
        ];

        $categoryIds = [];
        foreach ($categories as $cat) {
            $slug = Str::slug($cat['name']);
            $category = Category::query()->updateOrCreate(
                ['slug' => $slug],
                [
                    'name' => $cat['name'],
                    'description' => "Customized {$cat['name']} holiday packages.",
                    'image' => TourImageUrls::categories()[$slug] ?? null,
                    'is_active' => true,
                    'sort_order' => $cat['sort_order'],
                ]
            );
            $categoryIds[$cat['name']] = $category->id;
        }

        $packages = [
            [
                'category' => 'Himachal Pradesh',
                'title' => 'Classic Shimla Manali Tour',
                'nights' => 5, 'days' => 6, 'city' => 'Chandigarh',
                'destinations' => [['name' => 'Manali', 'nights' => 3], ['name' => 'Shimla', 'nights' => 2]],
                'price_original' => 23885, 'price_discounted' => 19108, 'discount' => 20,
                'featured' => true, 'section' => null,
            ],
            [
                'category' => 'Himachal Pradesh',
                'title' => 'Enchanting Manali',
                'nights' => 3, 'days' => 4, 'city' => 'Delhi',
                'destinations' => [['name' => 'Manali', 'nights' => 3]],
                'price_original' => 20902, 'price_discounted' => 16721, 'discount' => 20,
                'featured' => true, 'section' => null,
                'advance' => 10000,
            ],
            [
                'category' => 'Himachal Pradesh',
                'title' => 'Manali Deluxe Honeymoon Ex Delhi',
                'nights' => 3, 'days' => 4, 'city' => 'Delhi',
                'destinations' => [['name' => 'Manali', 'nights' => 3]],
                'price_original' => 51975, 'price_discounted' => 38981, 'discount' => 25,
                'featured' => true, 'section' => 'honeymoon', 'unit' => 'per couple', 'advance' => 15000,
            ],
            [
                'category' => 'Rajasthan',
                'title' => 'Deluxe - Golden Triangle Tour',
                'nights' => 3, 'days' => 4, 'city' => 'Delhi',
                'destinations' => [['name' => 'Agra', 'nights' => 1], ['name' => 'Jaipur', 'nights' => 2]],
                'price_original' => 16269, 'price_discounted' => 16269, 'discount' => 0,
                'featured' => true, 'section' => null,
            ],
            [
                'category' => 'Rajasthan',
                'title' => 'Deluxe - Regal Rajasthan Explorer',
                'nights' => 6, 'days' => 7, 'city' => 'Jaipur',
                'destinations' => [['name' => 'Jaipur', 'nights' => 2], ['name' => 'Jodhpur', 'nights' => 2], ['name' => 'Udaipur', 'nights' => 2]],
                'price_original' => 12285, 'price_discounted' => 9828, 'discount' => 20,
                'featured' => false, 'section' => null, 'advance' => 10000,
            ],
            [
                'category' => 'Ladakh',
                'title' => 'Most Wanted Ladakh Package Tour',
                'nights' => 5, 'days' => 6, 'city' => 'Leh',
                'destinations' => [['name' => 'Leh', 'nights' => 2], ['name' => 'Nubra Valley', 'nights' => 1], ['name' => 'Pangong Lake', 'nights' => 1]],
                'price_original' => 16269, 'price_discounted' => 16269, 'discount' => 0,
                'featured' => true, 'section' => null, 'advance' => 10000,
            ],
            [
                'category' => 'Kashmir',
                'title' => 'Mesmerising Kashmir',
                'nights' => 4, 'days' => 5, 'city' => 'Srinagar',
                'destinations' => [['name' => 'Srinagar', 'nights' => 4]],
                'price_original' => 30000, 'price_discounted' => 24000, 'discount' => 20,
                'featured' => false, 'section' => null, 'advance' => 10000,
            ],
            [
                'category' => 'Himachal Pradesh',
                'title' => 'Manali Together',
                'nights' => 3, 'days' => 4, 'city' => 'Delhi',
                'destinations' => [['name' => 'Manali', 'nights' => 3]],
                'price_original' => 31992, 'price_discounted' => 25594, 'discount' => 20,
                'featured' => false, 'section' => 'family', 'advance' => 10000,
            ],
            [
                'category' => 'Himachal Pradesh',
                'title' => 'Shimla Family Fiesta',
                'nights' => 2, 'days' => 3, 'city' => 'Delhi',
                'destinations' => [['name' => 'Shimla', 'nights' => 2]],
                'price_original' => 22608, 'price_discounted' => 18086, 'discount' => 20,
                'featured' => false, 'section' => 'family', 'advance' => 10000,
            ],
            [
                'category' => 'Uttarakhand',
                'title' => 'Rishikesh – Mussoorie Himalayan Escape',
                'nights' => 3, 'days' => 4, 'city' => 'Delhi',
                'destinations' => [['name' => 'Mussoorie', 'nights' => 2], ['name' => 'Rishikesh', 'nights' => 1]],
                'price_original' => 23376, 'price_discounted' => 18701, 'discount' => 20,
                'featured' => true, 'section' => null, 'advance' => 10000,
            ],
        ];

        foreach ($packages as $index => $pkg) {
            $slug = Str::slug($pkg['title']);
            TourPackage::query()->updateOrCreate(
                ['slug' => $slug],
                [
                    'category_id' => $categoryIds[$pkg['category']],
                    'image' => TourImageUrls::packages()[$slug] ?? null,
                    'title' => $pkg['title'],
                    'subtitle' => 'Customizable package with handpicked stays.',
                    'description' => 'A fully customizable itinerary with hotels, sightseeing and transport support.',
                    'itinerary' => "Day 1: Arrival and local sightseeing.\nDay 2-3: Explore highlights.\nFinal day: Return journey.",
                    'inclusions' => "Accommodation\nBreakfast\nSightseeing\nTransport as per itinerary",
                    'duration_nights' => $pkg['nights'],
                    'duration_days' => $pkg['days'],
                    'departure_city' => $pkg['city'],
                    'destinations' => $pkg['destinations'],
                    'price_original' => $pkg['price_original'],
                    'price_discounted' => $pkg['price_discounted'],
                    'discount_percent' => $pkg['discount'],
                    'price_unit' => $pkg['unit'] ?? 'per person',
                    'book_advance_amount' => $pkg['advance'] ?? null,
                    'is_customizable' => true,
                    'is_featured' => $pkg['featured'],
                    'is_active' => true,
                    'section_tag' => $pkg['section'],
                    'valid_till' => now()->addYear()->toDateString(),
                    'sort_order' => $index + 1,
                ]
            );
        }
    }
}