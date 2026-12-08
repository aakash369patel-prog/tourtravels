<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BookingInquiry;
use App\Models\Review;
use App\Models\Category;
use App\Models\TourPackage;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'packageCount' => TourPackage::query()->count(),
            'categoryCount' => Category::query()->count(),
            'inquiryCount' => BookingInquiry::query()->count(),
            'newInquiries' => BookingInquiry::query()->with('tourPackage')->latest()->limit(10)->get(),
            'pendingReviews' => Review::query()->where('status', Review::STATUS_PENDING)->count(),
        ]);
    }
}