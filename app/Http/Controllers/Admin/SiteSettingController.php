<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\Coupon;
use App\Models\SiteSetting;
use Illuminate\Http\Request;

class SiteSettingController extends Controller
{
    public function edit()
    {
        $keys = [
            'tagline',
            'tour_phone',
            'hotel_phone',
            'transport_phone',
            'business_hours',
            'address_manali',
            'address_dharamshala',
            'booking_notify_email',
            'payments_enabled',
            'customer_accounts_enabled',
            'coupons_enabled',
            'agent_portal_enabled',
            'transfers_enabled',
            'trip_wizard_enabled',
        ];

        $settings = [];
        foreach ($keys as $key) {
            $settings[$key] = SiteSetting::getValue($key, '');
        }

        $banners = Banner::query()->orderBy('sort_order')->get();
        $activeCoupons = Coupon::query()->where('is_active', true)->orderBy('code')->get(['id', 'code', 'title']);

        return view('admin.settings.edit', compact('settings', 'banners', 'activeCoupons'));
    }

    public function update(Request $request)
    {
        foreach ($request->input('settings', []) as $key => $value) {
            SiteSetting::setValue($key, $value);
        }

        if ($request->has('banners')) {
            foreach ($request->input('banners', []) as $id => $bannerData) {
                $banner = Banner::query()->find($id);
                if (! $banner) {
                    continue;
                }

                $update = [
                    'title' => $bannerData['title'] ?? $banner->title,
                    'subtitle' => $bannerData['subtitle'] ?? $banner->subtitle,
                    'badge_text' => $bannerData['badge_text'] ?? $banner->badge_text,
                    'link_url' => $bannerData['link_url'] ?? $banner->link_url,
                    'coupon_id' => ! empty($bannerData['coupon_id']) ? (int) $bannerData['coupon_id'] : null,
                    'is_active' => isset($bannerData['is_active']),
                    'sort_order' => (int) ($bannerData['sort_order'] ?? 0),
                ];

                if ($request->hasFile("banner_images.$id")) {
                    $update['image'] = $request->file("banner_images.$id")->store('banners', 'public');
                }

                $banner->update($update);
            }
        }

        if ($request->filled('new_banner_title')) {
            Banner::query()->create([
                'title' => $request->string('new_banner_title'),
                'subtitle' => $request->input('new_banner_subtitle'),
                'badge_text' => $request->input('new_banner_badge'),
                'link_url' => $request->input('new_banner_link'),
                'is_active' => true,
                'sort_order' => (int) $request->input('new_banner_sort', 0),
                'image' => $request->hasFile('new_banner_image')
                    ? $request->file('new_banner_image')->store('banners', 'public')
                    : null,
            ]);
        }

        return back()->with('success', 'Settings saved.');
    }
}