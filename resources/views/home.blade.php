@extends('layouts.app')

@section('title', config('app.name').' - Tour Packages')

@section('content')
    <section class="hero hero--animated">
        <div class="hero-bg" aria-hidden="true"></div>
        <div class="hero-shapes" aria-hidden="true">
            <span class="shape shape-1"></span>
            <span class="shape shape-2"></span>
            <span class="shape shape-3"></span>
        </div>
        <div class="container hero-grid">
            <div class="hero-copy reveal is-visible">
                <p class="hero-eyebrow">
                    <span class="pulse-dot"></span>
                    {{ $settings['tagline'] }}
                </p>
                <h1>Discover India with <span class="text-gradient">handcrafted</span> tour journeys</h1>
                <p class="hero-lead">Fully customized packages across Himachal, Rajasthan, Ladakh, Kashmir, Kerala and more — best rates, local expertise, and trips built around you.</p>
                <div class="hero-actions">
                    <a href="{{ route('packages.index') }}" class="btn btn-primary btn-glow">Explore Packages</a>
                    <a href="#popular" class="btn btn-ghost">Popular Deals</a>
                </div>
                <dl class="hero-stats">
                    <div>
                        <dt><span data-count="1200" data-suffix="+">0</span></dt>
                        <dd>Happy travelers</dd>
                    </div>
                    <div>
                        <dt><span data-count="85" data-suffix="+">0</span></dt>
                        <dd>Curated packages</dd>
                    </div>
                    <div>
                        <dt>24/7</dt>
                        <dd>Travel support</dd>
                    </div>
                </dl>
            </div>
            <div class="hero-card reveal is-visible" style="--reveal-delay: 0.15s">
                <div class="hero-card-badge">Limited time</div>
                <strong>Offers to inspire you</strong>
                <p>Up to <em>40% OFF</em> on selected packages. Book early and save more on peak-season departures.</p>
                @php $heroBanner = $banners->first(); @endphp
                @if ($heroBanner)
                    <p class="hero-card-highlight">{{ $heroBanner->title }}</p>
                    @if ($heroBanner->subtitle)
                        <p class="hero-card-sub">{{ $heroBanner->subtitle }}</p>
                    @endif
                    @if ($heroBanner->coupon && $heroBanner->coupon->ends_at && $heroBanner->coupon->ends_at->isFuture())
                        @include('partials.offer-countdown', ['endsAt' => $heroBanner->coupon->ends_at, 'label' => 'Code '.$heroBanner->coupon->code.' ends in'])
                    @endif
                @endif
                @php
                    $heroLink = ($heroBanner?->coupon && $heroBanner->coupon->scope === 'package' && $heroBanner->coupon->tourPackage)
                        ? route('packages.show', ['slug' => $heroBanner->coupon->tourPackage->slug, 'coupon' => $heroBanner->coupon->code])
                        : ($heroBanner?->link_url ?: route('packages.index', ['valid_offers_only' => 1]));
                @endphp
                <a href="{{ $heroLink }}" class="btn btn-primary" style="margin-top:0.85rem;width:100%;">Browse deals</a>
            </div>
        </div>
        <div class="container hero-booking reveal is-visible" style="--reveal-delay: 0.25s">
            @include('partials.booking-widget')
        </div>
        <div class="hero-wave" aria-hidden="true"></div>
    </section>

    <section class="trust-strip">
        <div class="container trust-strip-inner reveal">
            <span>✓ Fully customizable itineraries</span>
            <span>✓ Best price guarantee</span>
            <span>✓ Expert local guides</span>
            <span>✓ Safe &amp; verified partners</span>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="section-head reveal">
                <div>
                    <p class="section-label">Where to next?</p>
                    <h2>Popular Destinations</h2>
                    <p>Handpicked states and regions loved by our travelers</p>
                </div>
                <a href="{{ route('packages.index') }}" class="link-arrow">View all</a>
            </div>
            <div class="category-grid reveal-stagger">
                @foreach ($categories as $category)
                    @php
                        $catImage = \App\Support\TourImageUrls::resolve($category->image, \App\Support\TourImageUrls::category($category->slug));
                    @endphp
                    <a class="category-card" href="{{ route('packages.index', ['category' => $category->slug]) }}" style="--cat-photo: url('{{ $catImage }}')">
                        <span class="category-overlay" aria-hidden="true"></span>
                        <span class="category-label">{{ $category->name }}</span>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    @if ($featured->isNotEmpty())
        <section class="section section--alt" id="featured">
            <div class="container">
                <div class="section-head reveal">
                    <div>
                        <p class="section-label">Editor's picks</p>
                        <h2>Featured Packages</h2>
                        <p>Best rates for upcoming seasons</p>
                    </div>
                </div>
                <div class="package-grid reveal-stagger">
                    @foreach ($featured as $package)
                        @include('partials.package-card', ['package' => $package])
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @if ($testimonials->isNotEmpty())
        <section class="section">
            <div class="container">
                <div class="section-head reveal">
                    <div>
                        <p class="section-label">Trusted travelers</p>
                        <h2>Reviews &amp; testimonials</h2>
                        <p>What guests say about their trips with us</p>
                    </div>
                </div>
                <div class="reviews-grid reveal-stagger">
                    @foreach ($testimonials as $review)
                        @include('partials.review-card', ['review' => $review, 'showPackage' => true])
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @if (isset($flashCoupons) && $flashCoupons->isNotEmpty())
        <section class="section section--alt">
            <div class="container">
                <div class="section-head reveal">
                    <div>
                        <p class="section-label">Seasonal</p>
                        <h2>Flash offers &amp; promo codes</h2>
                        <p>Apply at checkout on the package price estimate — limited time.</p>
                    </div>
                </div>
                <div class="flash-offer-grid reveal-stagger">
                    @foreach ($flashCoupons as $coupon)
                        <article class="flash-offer-card">
                            <code class="flash-offer-code">{{ $coupon->code }}</code>
                            <h3>{{ $coupon->title }}</h3>
                            @if ($coupon->description)
                                <p class="meta">{{ $coupon->description }}</p>
                            @endif
                            @if ($coupon->ends_at)
                                @include('partials.offer-countdown', ['endsAt' => $coupon->ends_at, 'label' => 'Ends in'])
                            @endif
                            @php
                                $flashUrl = $coupon->scope === 'package' && $coupon->tourPackage
                                    ? route('packages.show', ['slug' => $coupon->tourPackage->slug, 'coupon' => $coupon->code])
                                    : route('packages.index');
                            @endphp
                            <a href="{{ $flashUrl }}" class="btn btn-primary">Use code</a>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @if ($tourTrainPackages->isNotEmpty())
        <section class="section section--alt">
            <div class="container">
                <div class="section-head reveal">
                    <div>
                        <p class="section-label">Rail + road</p>
                        <h2>Tour + train combos</h2>
                        <p>Book your holiday and jump to train search with stations already filled in.</p>
                    </div>
                    <a href="{{ route('trains.index') }}" class="link-arrow">Train booking</a>
                </div>
                <div class="package-grid reveal-stagger">
                    @foreach ($tourTrainPackages as $package)
                        @include('partials.package-card', ['package' => $package])
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <section class="section">
        <div class="container">
            <div class="features-grid reveal-stagger">
                <article class="feature-card">
                    <span class="feature-icon">🗺️</span>
                    <h3>Custom itineraries</h3>
                    <p>Every trip is tailored to your dates, budget, and style — no one-size-fits-all tours.</p>
                </article>
                <article class="feature-card">
                    <span class="feature-icon">💰</span>
                    <h3>Transparent pricing</h3>
                    <p>See real discounts and savings upfront. Pay in easy installments where available.</p>
                </article>
                <article class="feature-card">
                    <span class="feature-icon">📞</span>
                    <h3>Human support</h3>
                    <p>Speak with travel experts on call — from planning to the day you return home.</p>
                </article>
                <article class="feature-card">
                    <span class="feature-icon">⭐</span>
                    <h3>Trusted experiences</h3>
                    <p>Verified hotels, transports, and activities across India's top destinations.</p>
                </article>
            </div>
        </div>
    </section>

  @foreach ([
      'honeymoon' => ['title' => 'Honeymoon Packages', 'subtitle' => 'Begin your journey together with curated romantic escapes.'],
      'family' => ['title' => 'Family Holiday Packages', 'subtitle' => 'Memorable holidays with your loved ones.'],
      'popular' => ['title' => 'Lowest Price Trips', 'subtitle' => 'Popular trips at the best prices.', 'id' => 'popular'],
  ] as $key => $section)
      @if ($sections[$key]->isNotEmpty())
          <section class="section @if($key === 'popular') section--alt @endif" @if(!empty($section['id'])) id="{{ $section['id'] }}" @endif>
              <div class="container">
                  <div class="section-head reveal">
                      <div>
                          <p class="section-label">{{ $key === 'honeymoon' ? 'Romance' : ($key === 'family' ? 'Together' : 'Best value') }}</p>
                          <h2>{{ $section['title'] }}</h2>
                          <p>{{ $section['subtitle'] }}</p>
                      </div>
                      <a href="{{ route('packages.index', ['section' => $key === 'popular' ? null : $key]) }}" class="link-arrow">See more</a>
                  </div>
                  <div class="package-grid reveal-stagger">
                      @foreach ($sections[$key] as $package)
                          @include('partials.package-card', ['package' => $package])
                      @endforeach
                  </div>
              </div>
          </section>
      @endif
  @endforeach

    <section class="cta-banner reveal">
        <div class="container cta-banner-inner">
            <div>
                <h2>Ready for your next adventure?</h2>
                <p>Tell us where you want to go — we'll craft the perfect itinerary and quote within hours.</p>
            </div>
            <div class="cta-actions">
                <a href="{{ route('packages.index') }}" class="btn btn-primary btn-glow">View all packages</a>
                <a href="tel:{{ preg_replace('/\D/', '', $settings['tour_phone'] ?? '+917876468424') }}" class="btn btn-outline-light">Call for a quote</a>
            </div>
        </div>
    </section>
@endsection