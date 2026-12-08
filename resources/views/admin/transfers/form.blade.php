@extends('layouts.admin')

@section('title', $route->exists ? 'Edit route' : 'New route')

@section('content')
    <h1>{{ $route->exists ? 'Edit transfer route' : 'New transfer route' }}</h1>
    <form method="post" action="{{ $route->exists ? route('admin.transfers.update', $route) : route('admin.transfers.store') }}" style="display:grid;gap:0.75rem;max-width:720px;">
        @csrf
        @if ($route->exists)
            @method('PUT')
        @endif

        <div style="background:#fff;border:1px solid var(--border);padding:1rem;border-radius:0.75rem;display:grid;gap:0.65rem;">
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:0.65rem;">
                <div>
                    <label>From</label>
                    <input class="form-control" name="from_place" value="{{ old('from_place', $route->from_place) }}" required>
                </div>
                <div>
                    <label>To</label>
                    <input class="form-control" name="to_place" value="{{ old('to_place', $route->to_place) }}" required>
                </div>
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:0.65rem;">
                <div>
                    <label>Region</label>
                    <input class="form-control" name="region" value="{{ old('region', $route->region) }}" placeholder="Himachal">
                </div>
                <div>
                    <label>Distance (km)</label>
                    <input class="form-control" type="number" name="distance_km" value="{{ old('distance_km', $route->distance_km) }}">
                </div>
                <div>
                    <label>Duration hint</label>
                    <input class="form-control" name="duration_hint" value="{{ old('duration_hint', $route->duration_hint) }}" placeholder="~8 hrs">
                </div>
            </div>
            <label><input type="checkbox" name="is_airport_route" value="1" @checked(old('is_airport_route', $route->is_airport_route))> Airport / station pickup route</label>
            <label><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $route->is_active ?? true))> Active on website</label>
            <div>
                <label>Sort order</label>
                <input class="form-control" type="number" name="sort_order" value="{{ old('sort_order', $route->sort_order ?? 0) }}" style="max-width:120px;">
            </div>
        </div>

        <div style="background:#fff;border:1px solid var(--border);padding:1rem;border-radius:0.75rem;">
            <h2 style="margin:0 0 0.75rem;">Vehicle fares (₹)</h2>
            <table class="table" style="width:100%;">
                <thead>
                    <tr>
                        <th>Vehicle</th>
                        <th>One way</th>
                        <th>Round trip</th>
                        <th>Max pax</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($vehicleTypes as $key => $meta)
                        @php $fare = $fares[$key] ?? null; @endphp
                        <tr>
                            <td>{{ $meta['label'] }} <span class="meta">({{ $meta['seats'] }})</span></td>
                            <td><input class="form-control" type="number" step="0.01" min="0" name="fares[{{ $key }}][price_one_way]" value="{{ old('fares.'.$key.'.price_one_way', $fare?->price_one_way) }}"></td>
                            <td><input class="form-control" type="number" step="0.01" min="0" name="fares[{{ $key }}][price_round_trip]" value="{{ old('fares.'.$key.'.price_round_trip', $fare?->price_round_trip) }}"></td>
                            <td><input class="form-control" type="number" min="1" max="20" name="fares[{{ $key }}][max_passengers]" value="{{ old('fares.'.$key.'.max_passengers', $fare?->max_passengers) }}" style="max-width:80px;"></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <button type="submit" class="btn btn-primary">Save route</button>
        <a href="{{ route('admin.transfers.index') }}" class="btn btn-outline">Cancel</a>
    </form>
@endsection