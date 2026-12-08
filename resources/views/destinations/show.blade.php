@extends('layouts.app')

@section('content')
    @php
        $imageUrl = \App\Support\TourImageUrls::category($destination->slug);
        $guideTitle = $destination->guide_title ?: ($destination->name.' travel guide');
    @endphp
    <section class="page-hero page-hero--compact">
        <div class="container page-hero-inner reveal is-visible">
            <p class="section-label" style="color:rgba(255,255,255,.85);">Destination guide</p>
            <h1>{{ $guideTitle }}</h1>
            @if ($destination->description)
                <p>{{ $destination->description }}</p>
            @endif
        </div>
    </section>
    <section class="section">
        <div class="container destination-guide">
            <img src="{{ $imageUrl }}" alt="{{ $destination->name }}" class="destination-guide-hero" loading="lazy">
            @if ($destination->guide_content)
                <article class="detail-prose destination-guide-content">{!! nl2br(e($destination->guide_content)) !!}</article>
            @else
                <p>We are preparing a detailed guide for {{ $destination->name }}. Browse packages below or contact us for a customized itinerary.</p>
            @endif
            <div class="destination-guide-cta">
                <a href="{{ route('packages.index', ['category' => $destination->slug]) }}" class="btn btn-primary">View {{ $destination->name }} packages</a>
                <a href="{{ route('destinations.index') }}" class="btn btn-ghost">All destinations</a>
            </div>
        </div>
    </section>
    <section class="section section--alt" id="reviews">
        <div class="container reviews-section">
            <div class="section-head">
                <h2>Traveler reviews — {{ $destination->name }}</h2>
            </div>
            <div class="reviews-layout">
                <div class="reviews-list">
                    @forelse ($reviews as $review)
                        @include('partials.review-card', ['review' => $review, 'showPackage' => true])
                    @empty
                        <p class="meta">No reviews yet for this destination.</p>
                    @endforelse
                </div>
                <div class="reviews-form-panel">
                    <h3>Review this destination</h3>
                    @include('partials.review-form', ['categoryId' => $destination->id])
                </div>
            </div>
        </div>
    </section>

    @if ($packages->isNotEmpty())
        <section class="section section--alt">
            <div class="container">
                <div class="section-head">
                    <h2>Popular {{ $destination->name }} packages</h2>
                </div>
                <div class="package-grid">
                    @foreach ($packages as $package)
                        @include('partials.package-card', ['package' => $package])
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection