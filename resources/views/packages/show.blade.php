@extends('layouts.app')

@section('title', $package->title.' - '.config('app.name'))

@section('content')
    <section class="section">
        <div class="container package-detail">
            <article class="detail-panel">
                @php
                    $imageUrl = \App\Support\TourImageUrls::resolve($package->image, \App\Support\TourImageUrls::package($package->slug));
                @endphp
                <img src="{{ $imageUrl }}" alt="{{ $package->title }}" style="width:100%;border-radius:0.75rem;margin-bottom:1rem;aspect-ratio:16/9;object-fit:cover;">
                <h1 style="margin:0 0 0.5rem;">{{ $package->title }}</h1>
                @if ($package->subtitle)
                    <p class="meta">{{ $package->subtitle }}</p>
                @endif
                <p class="meta">
                    {{ $package->category->name }}
                    @if ($package->duration_label) • {{ $package->duration_label }} @endif
                    @if ($package->departure_city) • Ex-{{ $package->departure_city }} @endif
                </p>

                @if (! empty($package->destinations))
                    <h3>Destinations</h3>
                    <ul>
                        @foreach ($package->destinations as $dest)
                            <li>{{ $dest['name'] }}@if (! empty($dest['nights'])) — {{ $dest['nights'] }} Night(s) @endif</li>
                        @endforeach
                    </ul>
                @endif

                @if ($package->description)
                    <h3>Overview</h3>
                    <p>{!! nl2br(e($package->description)) !!}</p>
                @endif

                @if ($package->itinerary)
                    <h3>Itinerary</h3>
                    <p>{!! nl2br(e($package->itinerary)) !!}</p>
                @endif

                @if ($package->inclusions)
                    <h3>Inclusions</h3>
                    <p>{!! nl2br(e($package->inclusions)) !!}</p>
                @endif

                <div class="price-row" style="margin-top:1rem;">
                    @if ($package->price_original > $package->price_discounted)
                        <span class="price-old">₹{{ number_format($package->price_original, 0) }}</span>
                    @endif
                    <span class="price-new">₹{{ number_format($package->price_discounted, 0) }}</span>
                    <span class="meta">({{ $package->price_unit }})</span>
                </div>
                @if ($package->book_advance_amount)
                    <p class="meta">Book with just ₹{{ number_format($package->book_advance_amount, 0) }}</p>
                @endif
            </article>

            <aside class="booking-panel">
                <h2 style="margin-top:0;">Book / Enquire</h2>
                <form method="post" action="{{ route('bookings.store') }}">
                    @csrf
                    <input type="hidden" name="inquiry_type" value="tour">
                    <input type="hidden" name="tour_package_id" value="{{ $package->id }}">
                    <div class="form-group">
                        <label>Name</label>
                        <input class="form-control" type="text" name="name" value="{{ old('name') }}" required>
                        @error('name') <div class="meta" style="color:#b91c1c;">{{ $message }}</div> @enderror
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <input class="form-control" type="email" name="email" value="{{ old('email') }}" required>
                        @error('email') <div class="meta" style="color:#b91c1c;">{{ $message }}</div> @enderror
                    </div>
                    <div class="form-group">
                        <label>Phone</label>
                        <input class="form-control" type="text" name="phone" value="{{ old('phone') }}" required>
                        @error('phone') <div class="meta" style="color:#b91c1c;">{{ $message }}</div> @enderror
                    </div>
                    <div class="form-group">
                        <label>Travel date</label>
                        <input class="form-control" type="date" name="travel_date" value="{{ old('travel_date') }}">
                    </div>
                    <div class="form-group">
                        <label>Travelers</label>
                        <input class="form-control" type="number" min="1" name="travelers_count" value="{{ old('travelers_count', 2) }}" required>
                    </div>
                    <div class="form-group">
                        <label>Message</label>
                        <textarea class="form-control" name="message" rows="4">{{ old('message') }}</textarea>
                    </div>
                    <button class="btn btn-primary" type="submit" style="width:100%;">Submit Enquiry</button>
                </form>
            </aside>
        </div>
    </section>

    @if ($related->isNotEmpty())
        <section class="section">
            <div class="container">
                <div class="section-head">
                    <h2>Related Packages</h2>
                </div>
                <div class="package-grid">
                    @foreach ($related as $item)
                        @include('partials.package-card', ['package' => $item])
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection