@extends('layouts.admin')

@php
    use App\Support\TourPackageContentParser;
    $storedCombo = old('train_combo_enabled') !== null
        ? old('train_combo_enabled')
        : (bool) ($package->train_combo['enabled'] ?? false);
    $combo = $package->train_combo ?? [];
    $destinationsText = old('destinations_text');
    if ($destinationsText === null && ! empty($package->destinations)) {
        $destinationsText = collect($package->destinations)->map(function ($d) {
            return isset($d['nights']) && $d['nights'] !== null
                ? ($d['name'].'|'.$d['nights'])
                : ($d['name'] ?? '');
        })->implode("\n");
    }
    $itineraryDaysText = old('itinerary_days_text', TourPackageContentParser::itineraryDaysToText($package->itinerary_days));
    $addonsText = old('addons_text', TourPackageContentParser::addonsToText($package->price_addons));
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
        <div style="display:grid;gap:0.5rem;background:#f8fafc;border:1px solid var(--border);padding:0.75rem;border-radius:0.5rem;">
            <strong style="font-size:0.9rem;">SEO</strong>
            <input class="form-control" style="width:100%;" name="meta_title" value="{{ old('meta_title', $package->meta_title) }}" placeholder="Meta title (optional)">
            <textarea class="form-control" style="width:100%;" name="meta_description" rows="2" maxlength="500" placeholder="Meta description up to 500 characters">{{ old('meta_description', $package->meta_description) }}</textarea>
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
                <label>B2B extra discount % (agents)</label>
                <input class="form-control" style="width:100%;" type="number" min="0" max="50" name="b2b_extra_discount_percent" value="{{ old('b2b_extra_discount_percent', $package->b2b_extra_discount_percent) }}" placeholder="Site default if empty">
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
            <label>Itinerary (short summary — optional)</label>
            <textarea class="form-control" style="width:100%;" name="itinerary" rows="3">{{ old('itinerary', $package->itinerary) }}</textarea>
        </div>
        <div class="form-group">
            <label>Day-wise itinerary (one line per day: <code>Day 1|Title|Activities...</code>)</label>
            <textarea class="form-control" style="width:100%;" name="itinerary_days_text" rows="6" placeholder="Day 1|Arrival in Manali|Pickup, check-in and Mall Road visit.">{{ $itineraryDaysText }}</textarea>
        </div>
        <div class="form-group">
            <label>Inclusions</label>
            <textarea class="form-control" style="width:100%;" name="inclusions" rows="4">{{ old('inclusions', $package->inclusions) }}</textarea>
        </div>
        <div class="form-group">
            <label>Exclusions</label>
            <textarea class="form-control" style="width:100%;" name="exclusions" rows="3" placeholder="Personal expenses, lunch/dinner unless stated, airfare...">{{ old('exclusions', $package->exclusions) }}</textarea>
        </div>
        <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:0.75rem;">
            <div>
                <label>Hotel category</label>
                <input class="form-control" style="width:100%;" name="hotel_category" value="{{ old('hotel_category', $package->hotel_category) }}" placeholder="3 Star Deluxe">
            </div>
            <div>
                <label>Best season</label>
                <input class="form-control" style="width:100%;" name="best_season" value="{{ old('best_season', $package->best_season) }}" placeholder="Apr – Jun, Oct – Feb">
            </div>
            <div>
                <label>Map search (Google)</label>
                <input class="form-control" style="width:100%;" name="map_query" value="{{ old('map_query', $package->map_query) }}" placeholder="Manali, Himachal Pradesh">
            </div>
        </div>
        <div class="form-group">
            <label>Child price (% of adult — ages 5–11)</label>
            <input class="form-control" style="width:120px;" type="number" min="0" max="100" name="child_price_percent" value="{{ old('child_price_percent', $package->child_price_percent ?? 70) }}">
        </div>
        <div style="background:#f8fafc;border:1px solid var(--border);padding:1rem;border-radius:0.75rem;display:grid;gap:0.65rem;">
            <h2 style="margin:0;font-size:1rem;">Tour + train combo</h2>
            <p style="margin:0;font-size:0.85rem;color:#64748b;">Links this package to train search with stations pre-filled. Leave disabled to use automatic suggestions from departure city + first destination (<code>config/tour_train_hubs.php</code>).</p>
            <label><input type="checkbox" name="train_combo_enabled" value="1" @checked($storedCombo)> Custom train combo (override auto)</label>
            <input class="form-control" name="train_combo_title" value="{{ old('train_combo_title', $combo['title'] ?? '') }}" placeholder="Headline e.g. Delhi to Chandigarh by train">
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:0.5rem;">
                <input class="form-control" name="train_combo_from_code" value="{{ old('train_combo_from_code', $combo['from_code'] ?? '') }}" placeholder="From code (NDLS)">
                <input class="form-control" name="train_combo_to_code" value="{{ old('train_combo_to_code', $combo['to_code'] ?? '') }}" placeholder="To code (CDG)">
                <input class="form-control" name="train_combo_from_label" value="{{ old('train_combo_from_label', $combo['from_label'] ?? '') }}" placeholder="From label">
                <input class="form-control" name="train_combo_to_label" value="{{ old('train_combo_to_label', $combo['to_label'] ?? '') }}" placeholder="To label">
            </div>
            <input class="form-control" style="max-width:120px;" name="train_combo_class" value="{{ old('train_combo_class', $combo['train_class'] ?? '') }}" placeholder="Class (3A)">
            <textarea class="form-control" name="train_combo_transfer_note" rows="2" placeholder="Road transfer note shown on package page">{{ old('train_combo_transfer_note', $combo['transfer_note'] ?? '') }}</textarea>
        </div>
        <div class="form-group">
            <label>Price add-ons (one per line: <code>Label|price|per_person</code> or <code>per_booking</code>)</label>
            <textarea class="form-control" style="width:100%;" name="addons_text" rows="3" placeholder="Private cab upgrade|2500|per_booking">{{ $addonsText }}</textarea>
        </div>
        <div class="form-group">
            <label>Package cover image</label>
            <input type="file" name="image" accept="image/*">
        </div>
        <div class="form-group">
            <label>Gallery images (optional, multiple)</label>
            <input type="file" name="gallery[]" accept="image/*" multiple>
            @if (! empty($package->gallery))
                <div style="display:grid;gap:0.5rem;margin-top:0.5rem;">
                    @foreach ($package->gallery as $path)
                        <label style="display:flex;align-items:center;gap:0.5rem;font-size:0.9rem;">
                            <input type="checkbox" name="remove_gallery[]" value="{{ $path }}"> Remove {{ basename($path) }}
                        </label>
                    @endforeach
                </div>
            @endif
        </div>
        <div style="display:flex;gap:1rem;flex-wrap:wrap;">
            <label><input type="checkbox" name="is_customizable" value="1" @checked(old('is_customizable', $package->is_customizable ?? true))> Customizable</label>
            <label><input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $package->is_featured ?? false))> Featured</label>
            <label><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $package->is_active ?? true))> Active</label>
        </div>
        <button class="btn btn-primary" type="submit">Save Package</button>
    </form>
@endsection