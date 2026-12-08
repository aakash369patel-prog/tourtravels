<?php

namespace App\Http\Controllers\Agent;

use App\Http\Controllers\Controller;
use App\Models\BookingInquiry;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $agent = $request->user();

        $inquiries = BookingInquiry::query()
            ->with('tourPackage')
            ->where('agent_id', $agent->id)
            ->latest()
            ->limit(20)
            ->get();

        $stats = [
            'total' => BookingInquiry::query()->where('agent_id', $agent->id)->count(),
            'open' => BookingInquiry::query()->where('agent_id', $agent->id)->whereNotIn('status', ['booked', 'closed'])->count(),
            'booked' => BookingInquiry::query()->where('agent_id', $agent->id)->where('status', 'booked')->count(),
            'commission_pipeline' => (float) BookingInquiry::query()
                ->where('agent_id', $agent->id)
                ->whereIn('status', ['new', 'contacted', 'quoted'])
                ->sum('estimated_commission'),
            'commission_booked' => (float) BookingInquiry::query()
                ->where('agent_id', $agent->id)
                ->where('status', 'booked')
                ->sum('estimated_commission'),
        ];

        return view('agent.dashboard', compact('agent', 'inquiries', 'stats'));
    }
}