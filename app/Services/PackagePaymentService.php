<?php

namespace App\Services;

use App\Mail\PaymentReceivedAdminMail;
use App\Mail\PaymentReceiptMail;
use App\Models\PackagePayment;
use App\Models\TourPackage;
use App\Models\User;
use App\Services\Payments\RazorpayGateway;
use App\Support\PackagePriceCalculator;
use App\Support\PaymentSettings;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class PackagePaymentService
{
    public function __construct(
        private readonly RazorpayGateway $razorpay,
        private readonly BookingInquiryNotificationService $bookingNotifications,
        private readonly CouponService $coupons,
    ) {}

    /**
     * @param  list<string>  $addonSlugs
     * @return array{payment: PackagePayment, order: array<string, mixed>}
     */
    public function createPendingOrder(
        User $user,
        TourPackage $package,
        int $adults,
        int $children,
        array $addonSlugs = [],
        ?string $couponCode = null,
    ): array {
        $coupon = null;
        if ($couponCode) {
            $validated = $this->coupons->validateForPackage($couponCode, $package, $adults, $children, $addonSlugs);
            if (! $validated['valid']) {
                throw new \InvalidArgumentException($validated['message']);
            }
            $coupon = $validated['coupon'];
        }

        $quote = PackagePriceCalculator::calculate($package, $adults, $children, $addonSlugs, $coupon);
        $receiptNumber = $this->generateReceiptNumber();

        $payment = PackagePayment::query()->create([
            'user_id' => $user->id,
            'tour_package_id' => $package->id,
            'coupon_id' => $coupon?->id,
            'coupon_code' => $quote['coupon_code'],
            'coupon_discount' => $quote['coupon_discount'] > 0 ? $quote['coupon_discount'] : null,
            'subtotal_before_coupon' => $quote['subtotal_before_coupon'],
            'receipt_number' => $receiptNumber,
            'status' => PackagePayment::STATUS_PENDING,
            'estimated_total' => $quote['estimated_total'],
            'advance_amount' => $quote['advance_amount'],
            'balance_due' => $quote['balance_due'],
            'adults' => $quote['adults'],
            'children' => $quote['children'],
            'line_items' => $quote['line_items'],
            'currency' => config('payments.currency', 'INR'),
            'gateway' => PaymentSettings::gateway(),
        ]);

        $amountPaise = (int) round((float) $payment->advance_amount * 100);
        $order = $this->razorpay->createOrder($amountPaise, $payment->receipt_number, $payment->currency);

        $payment->update(['gateway_order_id' => $order['id'] ?? null]);

        return ['payment' => $payment->fresh(['tourPackage', 'user']), 'order' => $order];
    }

    public function markPaidFromRazorpay(PackagePayment $payment, string $orderId, string $paymentId, string $signature): PackagePayment
    {
        if ($payment->status === PackagePayment::STATUS_PAID) {
            return $payment;
        }

        if (! $this->razorpay->verifyPaymentSignature($orderId, $paymentId, $signature)) {
            throw new \InvalidArgumentException('Payment verification failed.');
        }

        if ($payment->gateway_order_id && $payment->gateway_order_id !== $orderId) {
            throw new \InvalidArgumentException('Order mismatch.');
        }

        return DB::transaction(function () use ($payment, $paymentId) {
            $payment->update([
                'status' => PackagePayment::STATUS_PAID,
                'gateway_payment_id' => $paymentId,
                'paid_at' => now(),
            ]);

            $payment = $payment->fresh(['tourPackage', 'user', 'coupon']);
            if ($payment->coupon_id && $payment->coupon) {
                $this->coupons->incrementUsage($payment->coupon);
            }
            $this->sendReceiptNotifications($payment);

            return $payment;
        });
    }

    public function sendReceiptNotifications(PackagePayment $payment): void
    {
        $payment->loadMissing(['tourPackage', 'user']);

        if (config('payments.send_receipt_email', true)) {
            try {
                Mail::to($payment->user->email)->send(new PaymentReceiptMail($payment));
            } catch (\Throwable $e) {
                Log::error('Payment receipt email failed', ['payment_id' => $payment->id, 'error' => $e->getMessage()]);
            }
        }

        if (! config('payments.notify_admin', true)) {
            return;
        }

        $recipients = $this->bookingNotifications->adminRecipientEmails();
        if ($recipients === []) {
            return;
        }

        try {
            Mail::to($recipients)->send(new PaymentReceivedAdminMail($payment));
        } catch (\Throwable $e) {
            Log::error('Admin payment notification failed', ['payment_id' => $payment->id, 'error' => $e->getMessage()]);
        }
    }

    private function generateReceiptNumber(): string
    {
        $prefix = 'JP'.now()->format('y');

        do {
            $suffix = str_pad((string) random_int(1, 999999), 6, '0', STR_PAD_LEFT);
            $number = $prefix.'-'.$suffix;
        } while (PackagePayment::query()->where('receipt_number', $number)->exists());

        return $number;
    }
}