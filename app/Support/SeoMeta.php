<?php

namespace App\Support;

use App\Models\Category;
use App\Models\SiteSetting;
use App\Models\TourPackage;
use Illuminate\Support\Str;

class SeoMeta
{
    /**
     * @param  list<array<string, mixed>>|null  $jsonLdGraph
     */
    public function __construct(
        public string $title,
        public string $description,
        public string $canonical,
        public string $ogImage,
        public string $ogType = 'website',
        public ?array $jsonLdGraph = null,
        public bool $noindex = false,
    ) {}

    public static function forHome(): self
    {
        $name = config('app.name');
        $tagline = SiteSetting::getValue('tagline', 'Customized tour packages across India');

        return new self(
            title: "{$name} | India Tour Packages & Train Booking",
            description: Str::limit($tagline.' Book Himachal, Rajasthan, Kashmir, Kerala holidays with expert support.', 160),
            canonical: route('home'),
            ogImage: asset('images/tours/hero-india.jpg'),
            ogType: 'website',
            jsonLdGraph: [
                self::organizationSchema(),
                self::websiteSchema(),
            ],
        );
    }

    public static function forPackagesIndex(?string $categoryName = null): self
    {
        $title = $categoryName
            ? "{$categoryName} Tour Packages | ".config('app.name')
            : 'Tour Packages in India | '.config('app.name');

        $description = $categoryName
            ? "Browse customized {$categoryName} holiday packages with transparent pricing and expert planning."
            : 'Search and filter India tour packages by budget, duration, and departure city. Honeymoon, family, and adventure trips.';

        return new self(
            title: $title,
            description: Str::limit($description, 160),
            canonical: url()->current(),
            ogImage: asset('images/tours/banner-offers.jpg'),
            jsonLdGraph: [self::organizationSchema()],
        );
    }

    public static function forPackage(TourPackage $package): self
    {
        $title = $package->meta_title ?: ($package->title.' Tour Package | '.config('app.name'));
        $description = $package->meta_description
            ?: Str::limit(strip_tags((string) ($package->subtitle ?: $package->description ?: '')), 160);
        if ($description === '') {
            $description = "{$package->title} — {$package->duration_label}. Departing {$package->departure_city}. Book with ".config('app.name').'.';
        }

        $image = $package->galleryUrls()[0];
        $url = route('packages.show', $package->slug);

        return new self(
            title: $title,
            description: Str::limit($description, 160),
            canonical: $url,
            ogImage: $image,
            ogType: 'product',
            jsonLdGraph: self::packageSchemaGraph($package, $url, $image, $description),
        );
    }

    public static function forDestination(Category $category): self
    {
        $guideTitle = $category->guide_title ?: ($category->name.' Travel Guide');
        $title = $category->meta_title ?: ($guideTitle.' | '.config('app.name'));
        $description = $category->meta_description
            ?: Str::limit(strip_tags((string) ($category->description ?: $category->guide_content ?: '')), 160);

        $image = TourImageUrls::category($category->slug);
        $url = route('destinations.show', $category->slug);

        return new self(
            title: $title,
            description: Str::limit($description, 160),
            canonical: $url,
            ogImage: $image,
            ogType: 'article',
            jsonLdGraph: [
                self::organizationSchema(),
                [
                    '@type' => 'Article',
                    'headline' => $guideTitle,
                    'description' => $description,
                    'image' => [$image],
                    'author' => ['@type' => 'Organization', 'name' => config('app.name')],
                    'mainEntityOfPage' => $url,
                ],
            ],
        );
    }

    public static function forDestinationsIndex(): self
    {
        return new self(
            title: 'India Destination Guides | '.config('app.name'),
            description: 'Planning tips, best seasons, and tour ideas for Himachal, Rajasthan, Ladakh, Kashmir, Kerala, and Uttarakhand.',
            canonical: route('destinations.index'),
            ogImage: asset('images/tours/hero-india.jpg'),
            jsonLdGraph: [self::organizationSchema()],
        );
    }

    public static function forTrains(): self
    {
        return new self(
            title: 'Train Booking & IRCTC Search | '.config('app.name'),
            description: 'Search trains between Indian stations, check availability, fares, and PNR status. Combine rail with our tour packages.',
            canonical: route('trains.index'),
            ogImage: asset('images/tours/hero-india.jpg'),
        );
    }

    public static function simple(string $title, string $description, string $canonical, ?string $image = null): self
    {
        return new self(
            title: $title,
            description: Str::limit($description, 160),
            canonical: $canonical,
            ogImage: $image ?: asset('images/tours/hero-india.jpg'),
        );
    }

    /**
     * @return array<string, mixed>
     */
    private static function organizationSchema(): array
    {
        $phone = SiteSetting::getValue('tour_phone', '+91 7876468424');

        return [
            '@type' => 'TravelAgency',
            'name' => config('app.name'),
            'url' => url('/'),
            'telephone' => $phone,
            'areaServed' => 'IN',
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private static function websiteSchema(): array
    {
        return [
            '@type' => 'WebSite',
            'name' => config('app.name'),
            'url' => url('/'),
            'potentialAction' => [
                '@type' => 'SearchAction',
                'target' => route('packages.index', ['q' => '{search_term_string}']),
                'query-input' => 'required name=search_term_string',
            ],
        ];
    }

    /**
     * @return list<array<string, mixed>>
     */
    private static function packageSchemaGraph(TourPackage $package, string $url, string $image, string $description): array
    {
        $trip = [
            '@type' => 'TouristTrip',
            'name' => $package->title,
            'description' => $description,
            'image' => [$image],
            'url' => $url,
            'touristType' => $package->section_tag ?: 'Leisure',
        ];

        if ($package->duration_days > 0) {
            $trip['itinerary'] = [
                '@type' => 'ItemList',
                'numberOfItems' => $package->duration_days,
                'name' => $package->duration_label,
            ];
        }

        $reviewCount = $package->approvedReviewsCount();
        $reviewAvg = $package->averageRating();
        if ($reviewCount > 0 && $reviewAvg) {
            $trip['aggregateRating'] = [
                '@type' => 'AggregateRating',
                'ratingValue' => $reviewAvg,
                'reviewCount' => $reviewCount,
                'bestRating' => 5,
                'worstRating' => 1,
            ];
        }

        $offer = [
            '@type' => 'Offer',
            'url' => $url,
            'price' => (float) $package->price_discounted,
            'priceCurrency' => 'INR',
            'availability' => 'https://schema.org/InStock',
            'priceValidUntil' => $package->valid_till?->toDateString(),
            'seller' => ['@type' => 'TravelAgency', 'name' => config('app.name')],
        ];

        return [self::organizationSchema(), $trip, $offer];
    }
}