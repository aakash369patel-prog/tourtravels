<?php

namespace App\Support;

class TourImageUrls
{
    public const HERO = 'images/tours/hero-india.jpg';

    /**
     * Resolve a stored path (URL, public disk, or site images/) to a full asset URL.
     */
    public static function resolve(?string $path, string $fallback): string
    {
        if (! $path) {
            return $fallback;
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        if (str_starts_with($path, 'images/')) {
            return asset($path);
        }

        return asset('storage/'.$path);
    }

    public static function hero(): string
    {
        return asset(self::HERO);
    }

    public static function category(string $slug): string
    {
        $images = self::categories();

        return asset($images[$slug] ?? 'images/tours/categories/himachal-pradesh.jpg');
    }

    public static function categories(): array
    {
        return [
            'himachal-pradesh' => 'images/tours/categories/himachal-pradesh.jpg',
            'rajasthan' => 'images/tours/categories/rajasthan.jpg',
            'ladakh' => 'images/tours/categories/ladakh.jpg',
            'kashmir' => 'images/tours/categories/kashmir.jpg',
            'kerala' => 'images/tours/categories/kerala.jpg',
            'uttarakhand' => 'images/tours/categories/uttarakhand.jpg',
        ];
    }

    public static function package(string $slug): string
    {
        $images = self::packages();

        return asset($images[$slug] ?? 'images/tours/packages/default-himalaya.jpg');
    }

    public static function packages(): array
    {
        return [
            'classic-shimla-manali-tour' => 'images/tours/packages/classic-shimla-manali.jpg',
            'enchanting-manali' => 'images/tours/packages/enchanting-manali.jpg',
            'manali-deluxe-honeymoon-ex-delhi' => 'images/tours/packages/manali-honeymoon.jpg',
            'deluxe-golden-triangle-tour' => 'images/tours/packages/golden-triangle.jpg',
            'deluxe-regal-rajasthan-explorer' => 'images/tours/packages/rajasthan-explorer.jpg',
            'most-wanted-ladakh-package-tour' => 'images/tours/packages/ladakh.jpg',
            'mesmerising-kashmir' => 'images/tours/packages/kashmir.jpg',
            'manali-together' => 'images/tours/packages/manali-family.jpg',
            'shimla-family-fiesta' => 'images/tours/packages/shimla-family.jpg',
            'rishikesh-mussoorie-himalayan-escape' => 'images/tours/packages/uttarakhand.jpg',
        ];
    }

    public static function bannerOffers(): string
    {
        return asset('images/tours/banner-offers.jpg');
    }
}