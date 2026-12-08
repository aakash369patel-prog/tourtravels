<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BookingInquiry;
use Illuminate\Http\Request;

class BookingInquiryController extends Controller
{
    public function index()
    {
        $inquiries = BookingInquiry::query()->with(['tourPackage', 'transferRoute'])->latest()->paginate(25);

        return view('admin.inquiries.index', compact('inquiries'));
    }

    public function updateStatus(Request $request, BookingInquiry $inquiry)
    {
        $request->validate(['status' => 'required|in:new,contacted,quoted,booked,closed']);

        $inquiry->update(['status' => $request->status]);

        return back()->with('success', 'Status updated.');
    }
}