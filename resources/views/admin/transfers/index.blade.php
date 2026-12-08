@extends('layouts.admin')

@section('title', 'Transfers')

@section('content')
    <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:0.75rem;">
        <div>
            <h1 style="margin:0;">Cab &amp; tempo routes</h1>
            <p class="meta">Public page: <a href="{{ route('transfers.index') }}" target="_blank">/transfers</a></p>
        </div>
        <a href="{{ route('admin.transfers.create') }}" class="btn btn-primary">Add route</a>
    </div>

    <table class="table" style="width:100%;margin-top:1rem;background:#fff;">
        <thead>
            <tr>
                <th>Route</th>
                <th>Region</th>
                <th>Fares</th>
                <th>Status</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse ($routes as $route)
                <tr>
                    <td>
                        <strong>{{ $route->routeLabel() }}</strong>
                        @if ($route->is_airport_route) <span class="meta">· Airport</span> @endif
                        @if ($route->duration_hint)<br><span class="meta">{{ $route->duration_hint }}</span>@endif
                    </td>
                    <td>{{ $route->region ?? '—' }}</td>
                    <td style="font-size:0.85rem;">
                        @foreach ($route->fares as $fare)
                            {{ $fare->vehicle_type }}: ₹{{ number_format((float) $fare->price_one_way, 0) }}
                            @if (! $loop->last) · @endif
                        @endforeach
                    </td>
                    <td>{{ $route->is_active ? 'Live' : 'Hidden' }}</td>
                    <td style="white-space:nowrap;">
                        <a href="{{ route('admin.transfers.edit', $route) }}" class="btn btn-outline">Edit</a>
                        <form method="post" action="{{ route('admin.transfers.destroy', $route) }}" style="display:inline;" onsubmit="return confirm('Delete route?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5">No routes. Run TransferRouteSeeder or add manually.</td></tr>
            @endforelse
        </tbody>
    </table>

    {{ $routes->links() }}
@endsection