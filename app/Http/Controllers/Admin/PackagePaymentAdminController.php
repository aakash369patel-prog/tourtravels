<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PackagePayment;

class PackagePaymentAdminController extends Controller
{
    public function index()
    {
        $payments = PackagePayment::query()
            ->with(['user', 'tourPackage'])
            ->latest()
            ->paginate(25);

        return view('admin.payments.index', compact('payments'));
    }
}