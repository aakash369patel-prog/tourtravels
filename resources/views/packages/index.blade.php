@extends('layouts.app')

@section('title', 'Tour Packages - '.config('app.name'))

@section('content')
    @php
        $hasFilters = collect(request()->query())->except('page')->filter(fn ($v) => $v !== null && $v !== '')->isNotEmpty();
        $priceFloor = (int) floor($filterBounds['price_min'] ?? 0);
        $priceCeil = (int) ceil($filterBounds['price_max'] ?? 0);
        $nightsFloor = (int) ($filterBounds['nights_min'] ?? 0);
        $nightsCeil = (int) ($filterBounds['nights_max'] ?? 0);
    @endphp
    <section class="page-hero">
        <div class="container page-hero-inner reveal is-visible">
            <p class="section-label" style="color:rgba(255,255,255,.85);">Explore India</p>
            <h1>Tour Packages</h1>
            <p>Search, filter, and book customized holidays — all packages updated live from our catalog.</p>
        </div>
    </section>
    <section class="section">
        <div class="container">
            <div class="package-listing-head">
                <div>
                    <h2>Tour Packages</h2>
                    <p>
                        @if ($packages->total() > 0)
                            Showing {{ $packages->firstItem() }}–{{ $packages->lastItem() }} of {{ $packages->total() }} packages
                        @else
                            No packages match your filters
                        @endif
                    </p>
                </div>
                @if ($hasFilters)
                    <a href="{{ route('packages.index') }}" class="btn btn-ghost">Clear all filters</a>
                @endif
            </div>

            <form class="filters-panel" method="get" action="{{ route('packages.index') }}">
                <div class="filters-panel-row filters-panel-row--primary">
                    <input type="search" name="q" class="form-control" placeholder="Search title, city, keywords…" value="{{ request('q') }}" aria-label="Search packages">
                    <select name="category" class="form-control" aria-label="Category">
                        <option value="">All categories</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->slug }}" @selected(request('category') === $category->slug)>{{ $category->name }}</option>
                        @endforeach
                    </select>
                    <select name="departure_city" class="form-control" aria-label="Departure city">
                        <option value="">Any departure</option>
                        @foreach ($departureCities as $city)
                            <option value="{{ $city }}" @selected(request('departure_city') === $city)>Ex-{{ $city }}</option>
                        @endforeach
                    </select>
                    <select name="sort" class="form-control" aria-label="Sort by">
                        <option value="default" @selected(request('sort', 'default') === 'default')>Sort: Recommended</option>
                        <option value="price_asc" @selected(request('sort') === 'price_asc')>Price: Low to high</option>
                        <option value="price_desc" @selected(request('sort') === 'price_desc')>Price: High to low</option>
                        <option value="discount" @selected(request('sort') === 'discount')>Highest discount</option>
                        <option value="popular" @selected(request('sort') === 'popular')>Most enquired</option>
                        <option value="newest" @selected(request('sort') === 'newest')>Newest</option>
                    </select>
                </div>

                <div class="filters-panel-row filters-panel-row--secondary">
                    <label class="filter-field">
                        <span>Budget min (₹)</span>
                        <input type="number" name="price_min" class="form-control" min="0" step="500" placeholder="{{ $priceFloor > 0 ? number_format($priceFloor, 0) : 'Min' }}" value="{{ request('price_min') }}">
                    </label>
                    <label class="filter-field">
                        <span>Budget max (₹)</span>
                        <input type="number" name="price_max" class="form-control" min="0" step="500" placeholder="{{ $priceCeil > 0 ? number_format($priceCeil, 0) : 'Max' }}" value="{{ request('price_max') }}">
                    </label>
                    <label class="filter-field">
                        <span>Min nights</span>
                        <input type="number" name="nights_min" class="form-control" min="0" max="60" placeholder="{{ $nightsFloor }}" value="{{ request('nights_min') }}">
                    </label>
                    <label class="filter-field">
                        <span>Max nights</span>
                        <input type="number" name="nights_max" class="form-control" min="0" max="60" placeholder="{{ $nightsCeil }}" value="{{ request('nights_max') }}">
                    </label>
                    <label class="filter-field">
                        <span>Min discount %</span>
                        <input type="number" name="min_discount" class="form-control" min="0" max="100" placeholder="e.g. 10" value="{{ request('min_discount') }}">
                    </label>
                    <label class="filter-field">
                        <span>Trip type</span>
                        <select name="section" class="form-control">
                            <option value="">All types</option>
                            <option value="honeymoon" @selected(request('section') === 'honeymoon')>Honeymoon</option>
                            <option value="family" @selected(request('section') === 'family')>Family</option>
                        </select>
                    </label>
                </div>

                <div class="filters-panel-row filters-panel-row--toggles">
                    <label class="filter-check"><input type="checkbox" name="customizable_only" value="1" @checked(request()->boolean('customizable_only'))> Customizable only</label>
                    <label class="filter-check"><input type="checkbox" name="valid_offers_only" value="1" @checked(request()->boolean('valid_offers_only'))> Active offers only</label>
                    <button type="submit" class="btn btn-primary">Apply filters</button>
                </div>
            </form>

            @if ($packages->isEmpty())
                <p class="package-empty">No packages found. Try widening your budget or clearing filters.</p>
            @else
                <div class="package-grid reveal-stagger">
                    @foreach ($packages as $package)
                        @include('partials.package-card', ['package' => $package])
                    @endforeach
                </div>
                <div class="package-pagination">
                    {{ $packages->links() }}
                </div>
            @endif
        </div>
    </section>
@endsection