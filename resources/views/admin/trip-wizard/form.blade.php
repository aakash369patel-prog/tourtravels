@extends('layouts.admin')

@section('title', $destination->exists ? 'Edit destination' : 'New destination')

@section('content')
    <h1>{{ $destination->exists ? 'Edit wizard destination' : 'New wizard destination' }}</h1>
    <form method="post" action="{{ $destination->exists ? route('admin.trip-wizard.update', $destination) : route('admin.trip-wizard.store') }}" style="display:grid;gap:0.75rem;max-width:640px;background:#fff;border:1px solid var(--border);padding:1rem;border-radius:0.75rem;">
        @csrf
        @if ($destination->exists)
            @method('PUT')
        @endif
        <div>
            <label>Name</label>
            <input class="form-control" name="name" value="{{ old('name', $destination->name) }}" required>
        </div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:0.65rem;">
            <div>
                <label>Region</label>
                <input class="form-control" name="region" value="{{ old('region', $destination->region) }}" placeholder="Himachal">
            </div>
            <div>
                <label>Subtitle</label>
                <input class="form-control" name="subtitle" value="{{ old('subtitle', $destination->subtitle) }}">
            </div>
        </div>
        <h3 style="margin:0.5rem 0 0;">Price per room per night (₹)</h3>
        <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:0.65rem;">
            <div><label>3★</label><input class="form-control" type="number" step="0.01" min="0" name="price_per_night_3star" value="{{ old('price_per_night_3star', $destination->price_per_night_3star) }}" required></div>
            <div><label>4★</label><input class="form-control" type="number" step="0.01" min="0" name="price_per_night_4star" value="{{ old('price_per_night_4star', $destination->price_per_night_4star) }}" required></div>
            <div><label>5★</label><input class="form-control" type="number" step="0.01" min="0" name="price_per_night_5star" value="{{ old('price_per_night_5star', $destination->price_per_night_5star) }}" required></div>
        </div>
        <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:0.65rem;">
            <div><label>Default nights</label><input class="form-control" type="number" min="1" name="default_nights" value="{{ old('default_nights', $destination->default_nights ?? 2) }}"></div>
            <div><label>Min nights</label><input class="form-control" type="number" min="1" name="min_nights" value="{{ old('min_nights', $destination->min_nights ?? 1) }}"></div>
            <div><label>Sort</label><input class="form-control" type="number" name="sort_order" value="{{ old('sort_order', $destination->sort_order ?? 0) }}"></div>
        </div>
        <label><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $destination->is_active ?? true))> Active</label>
        <button type="submit" class="btn btn-primary">Save</button>
        <a href="{{ route('admin.trip-wizard.index') }}" class="btn btn-outline">Cancel</a>
    </form>
@endsection