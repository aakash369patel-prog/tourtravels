<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TripWizardDestination;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class TripWizardDestinationController extends Controller
{
    public function index()
    {
        $destinations = TripWizardDestination::query()->orderBy('sort_order')->orderBy('name')->paginate(25);

        return view('admin.trip-wizard.index', compact('destinations'));
    }

    public function create()
    {
        return view('admin.trip-wizard.form', ['destination' => new TripWizardDestination(['is_active' => true, 'default_nights' => 2, 'min_nights' => 1])]);
    }

    public function store(Request $request)
    {
        TripWizardDestination::query()->create($this->validated($request));

        return redirect()->route('admin.trip-wizard.index')->with('success', 'Destination added.');
    }

    public function edit(TripWizardDestination $trip_wizard)
    {
        return view('admin.trip-wizard.form', ['destination' => $trip_wizard]);
    }

    public function update(Request $request, TripWizardDestination $trip_wizard)
    {
        $trip_wizard->update($this->validated($request, $trip_wizard));

        return redirect()->route('admin.trip-wizard.index')->with('success', 'Destination updated.');
    }

    public function destroy(TripWizardDestination $trip_wizard)
    {
        $trip_wizard->delete();

        return redirect()->route('admin.trip-wizard.index')->with('success', 'Destination removed.');
    }

    private function validated(Request $request, ?TripWizardDestination $destination = null): array
    {
        $data = $request->validate([
            'name' => 'required|string|max:120',
            'slug' => 'nullable|string|max:140|unique:trip_wizard_destinations,slug,'.($destination?->id ?? 'NULL'),
            'region' => 'nullable|string|max:80',
            'subtitle' => 'nullable|string|max:200',
            'price_per_night_3star' => 'required|numeric|min:0',
            'price_per_night_4star' => 'required|numeric|min:0',
            'price_per_night_5star' => 'required|numeric|min:0',
            'default_nights' => 'nullable|integer|min:1|max:30',
            'min_nights' => 'nullable|integer|min:1|max:30',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
        ]);

        $data['slug'] = $data['slug'] ?: Str::slug($data['name']);
        $data['is_active'] = $request->boolean('is_active', true);
        $data['default_nights'] = (int) ($data['default_nights'] ?? 2);
        $data['min_nights'] = (int) ($data['min_nights'] ?? 1);

        return $data;
    }
}