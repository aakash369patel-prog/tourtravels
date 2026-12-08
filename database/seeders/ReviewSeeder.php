<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Review;
use App\Models\TourPackage;
use Illuminate\Database\Seeder;

class ReviewSeeder extends Seeder
{
    public function run(): void
    {
        $samples = [
            'classic-shimla-manali-tour' => [
                ['name' => 'Priya Sharma', 'city' => 'Mumbai', 'rating' => 5, 'title' => 'Smooth family trip', 'body' => 'Hotels were clean, driver was punctual, and the Shimla–Manali route was well planned. Kids loved Solang Valley. Would book again with JP Tours.', 'featured' => true],
                ['name' => 'Rahul Mehta', 'city' => 'Ahmedabad', 'rating' => 4, 'title' => 'Great value', 'body' => 'Good customization on meal plan and sightseeing stops. Manali stay was the highlight. Minor delay on pickup but team resolved it quickly.', 'featured' => false],
            ],
            'enchanting-manali' => [
                ['name' => 'Ananya & Vikram', 'city' => 'Delhi', 'rating' => 5, 'title' => 'Perfect long weekend', 'body' => 'We combined the suggested train to Chandigarh with this package. Volvo to Manali was comfortable and the hotel matched the photos.', 'featured' => true],
            ],
            'manali-deluxe-honeymoon-ex-delhi' => [
                ['name' => 'Neha K.', 'city' => 'Gurgaon', 'rating' => 5, 'title' => 'Honeymoon done right', 'body' => 'Romantic décor on arrival, private cab, and flexible schedule for photos at Rohtang. Thank you for making it stress-free.', 'featured' => true],
            ],
            'deluxe-golden-triangle-tour' => [
                ['name' => 'Suresh Iyer', 'city' => 'Chennai', 'rating' => 4, 'title' => 'Classic India in a week', 'body' => 'Jaipur and Agra guides were knowledgeable. Taj sunrise visit was organized perfectly. Tiring but worth every mile.', 'featured' => false],
            ],
            'mesmerising-kashmir' => [
                ['name' => 'Fatima Khan', 'city' => 'Hyderabad', 'rating' => 5, 'title' => 'Kashmir exceeded expectations', 'body' => 'Houseboat stay was magical and transfers felt safe throughout. Team checked on us daily during the valley tour.', 'featured' => true],
            ],
        ];

        foreach ($samples as $slug => $reviews) {
            $package = TourPackage::query()->where('slug', $slug)->first();
            if (! $package) {
                continue;
            }

            foreach ($reviews as $row) {
                Review::query()->updateOrCreate(
                    [
                        'tour_package_id' => $package->id,
                        'reviewer_name' => $row['name'],
                        'title' => $row['title'],
                    ],
                    [
                        'category_id' => $package->category_id,
                        'reviewer_location' => $row['city'],
                        'rating' => $row['rating'],
                        'body' => $row['body'],
                        'traveled_at' => now()->subMonths(rand(2, 14))->startOfMonth(),
                        'status' => Review::STATUS_APPROVED,
                        'is_featured' => $row['featured'],
                    ]
                );
            }
        }

        $himachal = Category::query()->where('slug', 'himachal-pradesh')->first();
        if ($himachal) {
            Review::query()->updateOrCreate(
                [
                    'category_id' => $himachal->id,
                    'reviewer_name' => 'Karan Singh',
                    'title' => 'Himachal done properly',
                ],
                [
                    'rating' => 5,
                    'body' => 'We browsed the destination guide first, then picked a Manali package. Helpful team and honest advice on best season for snow.',
                    'reviewer_location' => 'Chandigarh',
                    'status' => Review::STATUS_APPROVED,
                    'is_featured' => true,
                ]
            );
        }
    }
}