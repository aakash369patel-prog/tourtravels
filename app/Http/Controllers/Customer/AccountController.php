<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\PackagePayment;

class AccountController extends Controller
{
    public function dashboard()
    {
        $payments = PackagePayment::query()
            ->with('tourPackage')
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(10);

        return view('customer.account.dashboard', compact('payments'));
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