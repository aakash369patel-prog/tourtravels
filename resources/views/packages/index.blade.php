@extends('layouts.app')

@section('title', 'Tour Packages - '.config('app.name'))

@section('content')
    <section class="page-hero">
        <div class="container page-hero-inner reveal is-visible">
            <p class="section-label" style="color:rgba(255,255,255,.85);">Explore India</p>
            <h1>Tour Packages</h1>
            <p>Search, filter, and book customized holidays — all packages updated live from our catalog.</p>
        </div>
    </section>
    <section class="section">
        <div class="container">
            <div class="section-head">
                <div>
                    <h2>Tour Packages</h2>
                    <p>Search and filter packages dynamically from the database</p>
                </div>
            </div>

            <form class="filters" method="get" action="{{ route('packages.index') }}">
                <input type="text" name="q" class="form-control" placeholder="Search package..." value="{{ request('q') }}">
                <select name="category" class="form-control">
                    <option value="">All categories</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->slug }}" @selected(request('category') === $category->slug)>{{ $category->name }}</option>
                    @endforeach
                </select>
                <select name="section" class="form-control">
                    <option value="">All types</option>
                    <option value="honeymoon" @selected(request('section') === 'honeymoon')>Honeymoon</option>
                    <option value="family" @selected(request('section') === 'family')>Family</option>
                </select>
                <button type="submit" class="btn btn-primary">Filter</button>
            </form>

            @if ($packages->isEmpty())
                <p>No packages found. Try different filters.</p>
            @else
                <div class="package-grid reveal-stagger">
                    @foreach ($packages as $package)
                        @include('partials.package-card', ['package' => $package])
                    @endforeach
                </div>
                <div style="margin-top:1.25rem;">
                    {{ $packages->links() }}
                </div>
            @endif
        </div>
    </section>
@endsection