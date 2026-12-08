<?php

namespace App\Http\Controllers\Agent;

use App\Http\Controllers\Controller;
use App\Models\TourPackage;
use App\Services\AgentBulkEnquiryService;
use Illuminate\Http\Request;

class BulkEnquiryController extends Controller
{
    public function create()
    {
        $packages = TourPackage::query()
            ->where('is_active', true)
            ->orderBy('title')
            ->get(['id', 'title', 'departure_city', 'duration_nights']);

        return view('agent.bulk-enquiry.create', compact('packages'));
    }

    public function store(Request $request, AgentBulkEnquiryService $bulk)
    {
        $validated = $request->validate([
            'client_name' => 'required|string|max:120',
            'client_email' => 'required|email|max:120',
            'client_phone' => 'required|string|max:20',
            'notes' => 'nullable|string|max:2000',
            'lines' => 'required|array|min:1|max:15',
            'lines.*.tour_package_id' => 'required|exists:tour_packages,id',
            'lines.*.adults' => 'required|integer|min:1|max:20',
            'lines.*.children' => 'nullable|integer|min:0|max:20',
            'lines.*.travel_date' => 'nullable|date|after_or_equal:today',
        ]);

        $created = $bulk->submit(
            $request->user(),
            [
                'name' => $validated['client_name'],
                'email' => $validated['client_email'],
                'phone' => $validated['client_phone'],
            ],
            $validated['lines'],
            $validated['notes'] ?? null,
        );

        if ($created->isEmpty()) {
            return back()->withInput()->with('error', 'No valid package lines were submitted.');
        }

        return redirect()
            ->route('agent.dashboard')
            ->with('success', 'Bulk enquiry submitted ('.$created->count().' package line(s)). Batch ref: '.$created->first()->agent_batch_id);
    }
}