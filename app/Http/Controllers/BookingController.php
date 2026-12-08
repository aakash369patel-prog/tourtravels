<?php

namespace App\Http\Controllers;

use App\Models\BookingInquiry;
use App\Models\TourPackage;
use App\Services\BookingInquiryNotificationService;
use App\Services\CouponService;
use App\Services\TransferQuoteService;
use App\Support\CouponSettings;
use App\Support\TransferSettings;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function __construct(
        private readonly BookingInquiryNotificationService $notifications,
        private readonly CouponService $coupons,
        private readonly TransferQuoteService $transferQuotes,
    ) {}

    public function store(Request $request)
    {
        $rawType = $request->input('inquiry_type', 'tour');
        $type = in_array($rawType, ['train', 'transfer'], true) ? $rawType : 'tour';

        $rules = [
            'tour_package_id' => 'nullable|exists:tour_packages,id',
            'inquiry_type' => 'nullable|in:tour,train,transfer',
            'transfer_route_id' => 'nullable|exists:transfer_routes,id',
            'vehicle_type' => 'nullable|string|max:20',
            'transfer_trip_type' => 'nullable|in:one_way,round_trip',
            'quoted_fare' => 'nullable|numeric|min:0',
            'name' => 'required|string|max:120',
            'email' => 'required|email|max:120',
            'phone' => 'required|string|max:20',
            'travel_date' => 'nullable|date|after_or_equal:today',
            'travelers_count' => 'required|integer|min:1|max:50',
            'message' => 'nullable|string|max:2000',
            'from_station' => 'nullable|string|max:120',
            'to_station' => 'nullable|string|max:120',
            'train_class' => 'nullable|string|max:40',
            'coupon_code' => 'nullable|string|max:40',
        ];

        if ($type === 'train') {
            $rules['from_station'] = 'required|string|max:120';
            $rules['to_station'] = 'required|string|max:120';
        }

        if ($type === 'transfer') {
            $rules['transfer_route_id'] = 'required|exists:transfer_routes,id';
            $rules['vehicle_type'] = 'required|string|max:20';
            $rules['transfer_trip_type'] = 'required|in:one_way,round_trip';
        }

        $validated = $request->validate($rules);
        $validated['inquiry_type'] = $type;

        if ($type === 'train' || $type === 'transfer') {
            $validated['tour_package_id'] = null;
        }

        if ($type === 'transfer' && TransferSettings::enabled()) {
            $quote = $this->transferQuotes->quote(
                (int) $validated['transfer_route_id'],
                $validated['vehicle_type'],
                $validated['transfer_trip_type'],
            );
            if (! $quote['valid']) {
                return back()->withInput()->withErrors(['transfer_route_id' => $quote['message']]);
            }
            $validated['quoted_fare'] = $quote['amount'];
            $route = $quote['route'];
            $validated['from_station'] = $route->from_place;
            $validated['to_station'] = $route->to_place;
            $vehicleLabel = TransferSettings::vehicleLabel($validated['vehicle_type']);
            $tripLabel = $validated['transfer_trip_type'] === 'round_trip' ? 'Round trip' : 'One way';
            $prefix = '[Transfer quote: ₹'.number_format((float) $validated['quoted_fare'], 0).' — '.$vehicleLabel.', '.$tripLabel.']';
            $validated['message'] = trim($prefix."\n".($validated['message'] ?? ''));
        }

        $user = $request->user();
        if ($user && $user->isCustomer()) {
            $validated['user_id'] = $user->id;
            $validated['name'] = $user->name;
            $validated['email'] = $user->email;
            if (! empty($user->phone)) {
                $validated['phone'] = $user->phone;
            }
        }

        if ($type !== 'tour') {
            unset($validated['coupon_code']);
        }

        if ($type === 'tour' && CouponSettings::enabled() && ! empty($validated['coupon_code']) && ! empty($validated['tour_package_id'])) {
            $package = TourPackage::query()->find($validated['tour_package_id']);
            if ($package) {
                $travelers = (int) $validated['travelers_count'];
                $adults = max(1, $travelers);
                $couponResult = $this->coupons->validateForPackage(
                    $validated['coupon_code'],
                    $package,
                    $adults,
                    0,
                    [],
                );
                if ($couponResult['valid']) {
                    $validated['coupon_code'] = $couponResult['coupon']->code;
                    $validated['coupon_discount'] = $couponResult['quote']['coupon_discount'];
                } else {
                    unset($validated['coupon_code']);
                }
            }
        } else {
            unset($validated['coupon_code']);
        }

        $inquiry = BookingInquiry::query()->create($validated);
        $this->notifications->send($inquiry);

        $redirect = $validated['tour_package_id']
            ? TourPackage::query()->find($validated['tour_package_id'])?->slug
            : null;

        if ($redirect) {
            return redirect()->route('packages.show', $redirect)->with('success', 'Thank you! Our team will contact you shortly. Track status in My account if you are logged in.');
        }

        if ($type === 'train') {
            return redirect()
                ->route('home')
                ->withFragment('booking')
                ->with('success', 'Train booking request received! Our team will contact you shortly.')
                ->with('open_booking_tab', 'train');
        }

        if ($type === 'transfer') {
            return redirect()
                ->route('transfers.index')
                ->with('success', 'Transfer request received! Our team will confirm your cab and fare shortly.');
        }

        return back()->with('success', 'Thank you! Our team will contact you shortly.');
    }
}