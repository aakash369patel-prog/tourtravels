@extends('layouts.admin')

@section('title', 'Trip wizard')

@section('content')
    <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:0.75rem;">
        <div>
            <h1 style="margin:0;">Build-your-trip destinations</h1>
            <p class="meta">Public wizard: <a href="{{ route('trip-wizard.index') }}" target="_blank">/build-your-trip</a></p>
        </div>
        <a href="{{ route('admin.trip-wizard.create') }}" class="btn btn-primary">Add destination</a>
    </div>

    <table class="table" style="width:100%;margin-top:1rem;background:#fff;">
        <thead>
            <tr>
                <th>Destination</th>
                <th>3★ / 4★ / 5★ per night (₹)</th>
                <th>Nights</th>
                <th>Status</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse ($destinations as $destination)
                <tr>
                    <td>
                        <strong>{{ $destination->name }}</strong>
                        @if ($destination->region)<br><span class="meta">{{ $destination->region }}</span>@endif
                    </td>
                    <td style="font-size:0.85rem;">
                        {{ number_format((float) $destination->price_per_night_3star, 0) }} /
                        {{ number_format((float) $destination->price_per_night_4star, 0) }} /
                        {{ number_format((float) $destination->price_per_night_5star, 0) }}
                    </td>
                    <td class="meta">Default {{ $destination->default_nights }}, min {{ $destination->min_nights }}</td>
                    <td>{{ $destination->is_active ? 'Live' : 'Hidden' }}</td>
                    <td style="white-space:nowrap;">
                        <a href="{{ route('admin.trip-wizard.edit', $destination) }}" class="btn btn-outline">Edit</a>
                        <form method="post" action="{{ route('admin.trip-wizard.destroy', $destination) }}" style="display:inline;" onsubmit="return confirm('Delete?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5">No destinations. Run TripWizardDestinationSeeder.</td></tr>
            @endforelse
        </tbody>
    </table>

    {{ $destinations->links() }}
@endsection