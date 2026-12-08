<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TransferRoute;
use App\Models\TransferRouteFare;
use App\Support\TransferSettings;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class TransferRouteController extends Controller
{
    public function index()
    {
        $routes = TransferRoute::query()->with('fares')->orderBy('sort_order')->orderBy('from_place')->paginate(20);

        return view('admin.transfers.index', compact('routes'));
    }

    public function create()
    {
        return view('admin.transfers.form', [
            'route' => new TransferRoute(['is_active' => true]),
            'fares' => collect(),
            'vehicleTypes' => TransferSettings::vehicleTypes(),
        ]);
    }

    public function store(Request $request)
    {
        $route = TransferRoute::query()->create($this->validatedRoute($request));
        $this->syncFares($route, $request->input('fares', []));

        return redirect()->route('admin.transfers.index')->with('success', 'Transfer route created.');
    }

    public function edit(TransferRoute $transfer)
    {
        $fares = $transfer->fares()->get()->keyBy('vehicle_type');

        return view('admin.transfers.form', [
            'route' => $transfer,
            'fares' => $fares,
            'vehicleTypes' => TransferSettings::vehicleTypes(),
        ]);
    }

    public function update(Request $request, TransferRoute $transfer)
    {
        $transfer->update($this->validatedRoute($request, $transfer));
        $this->syncFares($transfer, $request->input('fares', []));

        return redirect()->route('admin.transfers.index')->with('success', 'Transfer route updated.');
    }

    public function destroy(TransferRoute $transfer)
    {
        $transfer->delete();

        return redirect()->route('admin.transfers.index')->with('success', 'Route deleted.');
    }

    private function validatedRoute(Request $request, ?TransferRoute $route = null): array
    {
        $data = $request->validate([
            'from_place' => 'required|string|max:120',
            'to_place' => 'required|string|max:120',
            'slug' => 'nullable|string|max:160|unique:transfer_routes,slug,'.($route?->id ?? 'NULL'),
            'region' => 'nullable|string|max:80',
            'is_airport_route' => 'nullable|boolean',
            'distance_km' => 'nullable|integer|min:1|max:2000',
            'duration_hint' => 'nullable|string|max:80',
            'notes' => 'nullable|string|max:2000',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
        ]);

        $data['slug'] = $data['slug'] ?: Str::slug($data['from_place'].'-to-'.$data['to_place']);
        $data['is_airport_route'] = $request->boolean('is_airport_route');
        $data['is_active'] = $request->boolean('is_active', true);
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);

        return $data;
    }

    /**
     * @param  array<string, array<string, mixed>>  $fareInput
     */
    private function syncFares(TransferRoute $route, array $fareInput): void
    {
        foreach (array_keys(TransferSettings::vehicleTypes()) as $vehicle) {
            $row = $fareInput[$vehicle] ?? [];
            $oneWay = $row['price_one_way'] ?? null;
            if ($oneWay === null || $oneWay === '' || (float) $oneWay <= 0) {
                TransferRouteFare::query()
                    ->where('transfer_route_id', $route->id)
                    ->where('vehicle_type', $vehicle)
                    ->delete();

                continue;
            }

            TransferRouteFare::query()->updateOrCreate(
                ['transfer_route_id' => $route->id, 'vehicle_type' => $vehicle],
                [
                    'price_one_way' => round((float) $oneWay, 2),
                    'price_round_trip' => isset($row['price_round_trip']) && $row['price_round_trip'] !== ''
                        ? round((float) $row['price_round_trip'], 2)
                        : null,
                    'max_passengers' => (int) ($row['max_passengers'] ?? match ($vehicle) {
                        'sedan' => 4,
                        'innova' => 6,
                        'tempo' => 12,
                        default => 4,
                    }),
                ],
            );
        }
    }
}