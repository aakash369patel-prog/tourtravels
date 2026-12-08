<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\PackagePayment;
use App\Models\TourPackage;
use App\Services\PackagePaymentService;
use App\Support\PaymentSettings;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PackagePaymentController extends Controller
{
    public function createOrder(Request $request, TourPackage $package, PackagePaymentService $payments): JsonResponse
    {
        if (! PaymentSettings::isOperational()) {
            return response()->json(['message' => 'Online payments are not enabled.'], 503);
        }

        if (! $package->is_active) {
            return response()->json(['message' => 'Package not available.'], 404);
        }

        $validated = $request->validate([
            'adults' => 'required|integer|min:1|max:20',
            'children' => 'nullable|integer|min:0|max:20',
            'addons' => 'nullable|array',
            'addons.*' => 'string|max:80',
            'coupon_code' => 'nullable|string|max:40',
        ]);

        $addonSlugs = $validated['addons'] ?? [];
        $available = collect($package->price_addons ?? [])->pluck('slug')->all();
        $addonSlugs = array_values(array_intersect($addonSlugs, $available));

        try {
            $result = $payments->createPendingOrder(
                $request->user(),
                $package,
                (int) $validated['adults'],
                (int) ($validated['children'] ?? 0),
                $addonSlugs,
                $validated['coupon_code'] ?? null,
            );
        } catch (\InvalidArgumentException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        } catch (\Throwable $e) {
            report($e);

            return response()->json(['message' => 'Could not start payment. Check Razorpay configuration.'], 500);
        }

        $payment = $result['payment'];

        return response()->json([
            'key' => config('payments.razorpay.key_id'),
            'amount' => (int) round((float) $payment->advance_amount * 100),
            'currency' => $payment->currency,
            'order_id' => $result['order']['id'] ?? null,
            'receipt_number' => $payment->receipt_number,
            'name' => config('app.name'),
            'description' => $package->title.' — advance',
            'prefill' => [
                'name' => $request->user()->name,
                'email' => $request->user()->email,
                'contact' => $request->user()->phone ?? '',
            ],
        ]);
    }

    public function verify(Request $request, PackagePaymentService $payments)
    {
        if (! PaymentSettings::isOperational()) {
            return redirect()->route('account.dashboard')->with('error', 'Payments are disabled.');
        }

        $validated = $request->validate([
            'razorpay_order_id' => 'required|string',
            'razorpay_payment_id' => 'required|string',
            'razorpay_signature' => 'required|string',
            'receipt_number' => 'required|string',
        ]);

        $payment = PackagePayment::query()
            ->where('receipt_number', $validated['receipt_number'])
            ->where('user_id', $request->user()->id)
            ->firstOrFail();

        try {
            $payments->markPaidFromRazorpay(
                $payment,
                $validated['razorpay_order_id'],
                $validated['razorpay_payment_id'],
                $validated['razorpay_signature'],
            );
        } catch (\Throwable $e) {
            $payment->update(['status' => PackagePayment::STATUS_FAILED]);
            report($e);

            return redirect()->route('account.dashboard')->with('error', 'Payment could not be verified.');
        }

        return redirect()
            ->route('account.receipt', $payment->receipt_number)
            ->with('success', 'Payment successful! Receipt sent to your email.');
    }
}