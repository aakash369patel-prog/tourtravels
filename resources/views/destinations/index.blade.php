@extends('layouts.app')

@section('content')
    <section class="page-hero">
        <div class="container page-hero-inner reveal is-visible">
            <p class="section-label" style="color:rgba(255,255,255,.85);">Travel guides</p>
            <h1>Destination guides</h1>
            <p>Best seasons, highlights, and tour ideas — plan your next trip with local insight.</p>
        </div>
    </section>
    <section class="section">
        <div class="container">
            <div class="category-grid reveal-stagger">
                @foreach ($destinations as $destination)
                    @php $imageUrl = \App\Support\TourImageUrls::category($destination->slug); @endphp
                    <a class="category-card" href="{{ route('destinations.show', $destination->slug) }}" style="--cat-photo: url('{{ $imageUrl }}')">
                        <span class="category-overlay" aria-hidden="true"></span>
                        <span class="category-label">{{ $destination->guide_title ?: $destination->name }}</span>
                    </a>
                @endforeach
            </div>
        </div>
    </section>
@endsection