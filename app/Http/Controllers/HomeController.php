<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\Coupon;
use App\Models\Category;
use App\Support\CouponSettings;
use App\Models\SiteSetting;
use App\Models\Review;
use App\Models\TourPackage;
use App\Support\SeoMeta;

class HomeController extends Controller
{
    public function index()
    {
        $banners = Banner::query()
            ->with(['coupon.tourPackage:id,slug'])
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $flashCoupons = CouponSettings::enabled()
            ? Coupon::query()->active()->with('tourPackage:id,slug')->where('is_flash_sale', true)->orderBy('ends_at')->limit(3)->get()
            : collect();
        $categories = Category::query()->where('is_active', true)->orderBy('sort_order')->get();
        $featured = TourPackage::query()
            ->with('category')
            ->withPublicReviewStats()
            ->where('is_active', true)
            ->where('is_featured', true)
            ->orderBy('sort_order')
            ->limit(8)
            ->get();

        $sections = [
            'honeymoon' => TourPackage::query()->with('category')->withPublicReviewStats()->where('section_tag', 'honeymoon')->where('is_active', true)->orderBy('sort_order')->limit(6)->get(),
            'family' => TourPackage::query()->with('category')->withPublicReviewStats()->where('section_tag', 'family')->where('is_active', true)->orderBy('sort_order')->limit(6)->get(),
            'popular' => TourPackage::query()->with('category')->withPublicReviewStats()->where('is_active', true)->orderByDesc('discount_percent')->limit(8)->get(),
        ];

        $tourTrainPackages = TourPackage::query()
            ->with('category')
            ->withPublicReviewStats()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get()
            ->filter(fn (TourPackage $package) => $package->hasTrainCombo())
            ->take(6)
            ->values();

        $settings = [
            'tagline' => SiteSetting::getValue('tagline', "India's growing travel booking platform"),
            'tour_phone' => SiteSetting::getValue('tour_phone', '+91 7876468424'),
            'business_hours' => SiteSetting::getValue('business_hours', '10 AM - 07 PM'),
            'address_manali' => SiteSetting::getValue('address_manali', 'Himalayan Shopping Arcade, Manali'),
        ];

        $testimonials = Review::query()
            ->approved()
            ->with('tourPackage')
            ->orderByDesc('is_featured')
            ->latest()
            ->limit(6)
            ->get();

        $seo = SeoMeta::forHome();

        return view('home', compact('banners', 'categories', 'featured', 'sections', 'settings', 'tourTrainPackages', 'testimonials', 'seo', 'flashCoupons'));
    }
}