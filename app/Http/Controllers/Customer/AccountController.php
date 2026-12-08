<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\BookingInquiry;
use App\Models\PackagePayment;
use App\Support\CustomerAccountSettings;
use Illuminate\Http\Request;

class AccountController extends Controller
{
    public function dashboard()
    {
        $user = auth()->user();

        $inquiries = $user->bookingInquiries()
            ->with('tourPackage')
            ->latest()
            ->limit(15)
            ->get();

        $wishlist = $user->wishlistedPackages()
            ->with('category')
            ->withPublicReviewStats()
            ->where('is_active', true)
            ->orderByPivot('created_at', 'desc')
            ->get();

        $payments = PackagePayment::query()
            ->with('tourPackage')
            ->where('user_id', $user->id)
            ->latest()
            ->limit(10)
            ->get();

        $customerAccountsEnabled = CustomerAccountSettings::enabled();

        return view('customer.account.dashboard', compact(
            'inquiries',
            'wishlist',
            'payments',
            'customerAccountsEnabled',
        ));
    }

    public function showInquiry(BookingInquiry $inquiry)
    {
        abort_unless($inquiry->user_id === auth()->id(), 403);

        $inquiry->load('tourPackage');

        return view('customer.account.inquiry', compact('inquiry'));
    }

    public function updateProfile(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'name' => 'required|string|max:120',
            'phone' => 'nullable|string|max:20',
            'password' => 'nullable|confirmed|min:8',
        ]);

        $user->name = $validated['name'];
        $user->phone = $validated['phone'] ?? null;

        if (! empty($validated['password'])) {
            $user->password = $validated['password'];
        }

        $user->save();

        return back()->with('success', 'Profile updated.');
    }

    public function showReceipt(string $receiptNumber)
    {
        $payment = PackagePayment::query()
            ->with(['tourPackage', 'user'])
            ->where('receipt_number', $receiptNumber)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        return view('customer.account.receipt', compact('payment'));
    }
}