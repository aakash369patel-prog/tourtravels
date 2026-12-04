@extends('layouts.admin')

@php
    $destinationsText = old('destinations_text');
    if ($destinationsText === null && ! empty($package->destinations)) {
        $destinationsText = collect($package->destinations)->map(function ($d) {
            return isset($d['nights']) && $d['nights'] !== null
                ? ($d['name'].'|'.$d['nights'])
                : ($d['name'] ?? '');
        })->implode("\n");
    }
@endphp

@section('title', $package->exists ? 'Edit Package' : 'Create Package')

@section('content')
    <h1>{{ $package->exists ? 'Edit' : 'Create' }} Tour Package</h1>
    <form method="post" enctype="multipart/form-data" action="{{ $package->exists ? route('admin.packages.update', $package) : route('admin.packages.store') }}" style="background:#fff;border:1px solid var(--border);padding:1rem;border-radius:0.75rem;max-width:900px;display:grid;gap:0.75rem;">
        @csrf
        @if ($package->exists) @method('PUT') @endif

        <div class="form-group">
            <label>Category</label>
            <select class="form-control" name="category_id" required style="width:100%;">
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected(old('category_id', $package->category_id) == $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="form-group">
            <label>Title</label>
            <input class="form-control" style="width:100%;" name="title" value="{{ old('title', $package->title) }}" required>
        </div>
        <div class="form-group">
            <label>Slug (optional)</label>
            <input class="form-control" style="width:100%;" name="slug" value="{{ old('slug', $package->slug) }}">
        </div>
        <div class="form-group">
            <label>Subtitle</label>
            <input class="form-control" style="width:100%;" name="subtitle" value="{{ old('subtitle', $package->subtitle) }}">
        </div>
        <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:0.75rem;">
            <div>
                <label>Nights</label>
                <input class="form-control" style="width:100%;" type="number" min="0" name="duration_nights" value="{{ old('duration_nights', $package->duration_nights ?? 0) }}" required>
            </div>
            <div>
                <label>Days</label>
                <input class="form-control" style="width:100%;" type="number" min="0" name="duration_days" value="{{ old('duration_days', $package->duration_days ?? 0) }}" required>
            </div>
            <div>
                <label>Departure city</label>
                <input class="form-control" style="width:100%;" name="departure_city" value="{{ old('departure_city', $package->departure_city) }}">
            </div>
        </div>
        <div class="form-group">
            <label>Destinations (one per line, optional nights: <code>Manali|3</code>)</label>
            <textarea class="form-control" style="width:100%;" name="destinations_text" rows="4">{{ $destinationsText }}</textarea>
        </div>
        <div style="display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:0.75rem;">
            <div>
                <label>Original price</label>
                <input class="form-control" style="width:100%;" type="number" step="0.01" min="0" name="price_original" value="{{ old('price_original', $package->price_original ?? 0) }}" required>
            </div>
            <div>
                <label>Discounted price</label>
                <input class="form-control" style="width:100%;" type="number" step="0.01" min="0" name="price_discounted" value="{{ old('price_discounted', $package->price_discounted ?? 0) }}" required>
            </div>
            <div>
                <label>Discount %</label>
                <input class="form-control" style="width:100%;" type="number" min="0" max="100" name="discount_percent" value="{{ old('discount_percent', $package->discount_percent ?? 0) }}">
            </div>
            <div>
                <label>Book advance</label>
                <input class="form-control" style="width:100%;" type="number" step="0.01" min="0" name="book_advance_amount" value="{{ old('book_advance_amount', $package->book_advance_amount) }}">
            </div>
        </div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:0.75rem;">
            <div>
                <label>Price unit</label>
                <input class="form-control" style="width:100%;" name="price_unit" value="{{ old('price_unit', $package->price_unit ?? 'per person') }}" required>
            </div>
            <div>
                <label>Section tag (honeymoon/family)</label>
                <input class="form-control" style="width:100%;" name="section_tag" value="{{ old('section_tag', $package->section_tag) }}">
            </div>
        </div>
        <div class="form-group">
            <label>Description</label>
            <textarea class="form-control" style="width:100%;" name="description" rows="4">{{ old('description', $package->description) }}</textarea>
        </div>
        <div class="form-group">
            <label>Itinerary</label>
            <textarea class="form-control" style="width:100%;" name="itinerary" rows="5">{{ old('itinerary', $package->itinerary) }}</textarea>
        </div>
        <div class="form-group">
            <label>Inclusions</label>
            <textarea class="form-control" style="width:100%;" name="inclusions" rows="4">{{ old('inclusions', $package->inclusions) }}</textarea>
        </div>
        <div class="form-group">
            <label>Package image</label>
            <input type="file" name="image" accept="image/*">
        </div>
        <div style="display:flex;gap:1rem;flex-wrap:wrap;">
            <label><input type="checkbox" name="is_customizable" value="1" @checked(old('is_customizable', $package->is_customizable ?? true))> Customizable</label>
            <label><input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $package->is_featured ?? false))> Featured</label>
            <label><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $package->is_active ?? true))> Active</label>
        </div>
        <button class="btn btn-primary" type="submit">Save Package</button>
    </form>
@endsection