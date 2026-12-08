@extends('layouts.app')

@section('title', $package->title.' - '.config('app.name'))

@section('content')
    @php
        $galleryUrls = $package->galleryUrls();
        $mainImage = $galleryUrls[0];
        $itineraryDays = $package->itinerary_days ?? [];
        $addons = $package->price_addons ?? [];
        $mapUrl = $package->mapEmbedUrl();
    @endphp
    <section class="section">
        <div class="container package-detail">
            <article class="detail-panel">
                <div class="package-gallery" data-package-gallery>
                    <img src="{{ $mainImage }}" alt="{{ $package->title }}" class="package-gallery-main" data-gallery-main>
                    @if (count($galleryUrls) > 1)
                        <div class="package-gallery-thumbs">
                            @foreach ($galleryUrls as $url)
                                <button type="button" class="package-gallery-thumb @if ($loop->first) is-active @endif" data-gallery-thumb data-gallery-src="{{ $url }}" aria-label="View image {{ $loop->iteration }}">
                                    <img src="{{ $url }}" alt="">
                                </button>
                            @endforeach
                        </div>
                    @endif
                </div>

                <div class="package-title-row">
                    <h1 class="package-detail-title">{{ $package->title }}</h1>
                    @if (($customerAccountsEnabled ?? false) && auth()->check() && ! auth()->user()->is_admin)
                        <form method="post" action="{{ route('account.wishlist.toggle', $package) }}" class="wishlist-toggle-form">
                            @csrf
                            <button type="submit" class="btn btn-ghost wishlist-btn @if ($inWishlist ?? false) is-active @endif" aria-pressed="{{ ($inWishlist ?? false) ? 'true' : 'false' }}">
                                {{ ($inWishlist ?? false) ? 'Saved' : 'Save' }}
                            </button>
                        </form>
                    @elseif (($customerAccountsEnabled ?? false) && ! auth()->check())
                        <a href="{{ route('login', ['redirect' => url()->current()]) }}" class="btn btn-ghost wishlist-btn">Save package</a>
                    @endif
                </div>
                @if ($package->subtitle)
                    <p class="meta">{{ $package->subtitle }}</p>
                @endif

                @if ($reviewCount > 0 && $reviewAverage)
                    <div class="package-rating-summary">
                        @include('partials.star-rating', ['rating' => $reviewAverage, 'size' => 'md'])
                        <span><strong>{{ number_format($reviewAverage, 1) }}</strong> · {{ $reviewCount }} review{{ $reviewCount === 1 ? '' : 's' }}</span>
                        <a href="#reviews" class="link-arrow" style="font-size:0.85rem;">Read reviews</a>
                    </div>
                @endif

                <div class="package-meta-chips">
                    <span>{{ $package->category->name }}</span>
                    @if ($package->duration_label)
                        <span>{{ $package->duration_label }}</span>
                    @endif
                    @if ($package->departure_city)
                        <span>Ex-{{ $package->departure_city }}</span>
                    @endif
                    @if ($package->hotel_category)
                        <span>{{ $package->hotel_category }}</span>
                    @endif
                    @if ($package->best_season)
                        <span>Best: {{ $package->best_season }}</span>
                    @endif
                </div>

                @if ($trainCombo ?? null)
                    @include('partials.tour-train-combo', ['trainCombo' => $trainCombo, 'package' => $package])
                @endif

                @if (! empty($package->destinations))
                    <h3 class="detail-section-title">Destinations</h3>
                    <ul class="detail-list">
                        @foreach ($package->destinations as $dest)
                            <li>{{ $dest['name'] }}@if (! empty($dest['nights'])) — {{ $dest['nights'] }} Night(s) @endif</li>
                        @endforeach
                    </ul>
                @endif

                @if ($package->description)
                    <h3 class="detail-section-title">Overview</h3>
                    <div class="detail-prose">{!! nl2br(e($package->description)) !!}</div>
                @endif

                @if (! empty($itineraryDays))
                    <h3 class="detail-section-title">Day-wise itinerary</h3>
                    <ol class="itinerary-timeline">
                        @foreach ($itineraryDays as $day)
                            <li class="itinerary-day">
                                <span class="itinerary-day-num">Day {{ $day['day'] ?? $loop->iteration }}</span>
                                <div class="itinerary-day-body">
                                    <strong>{{ $day['title'] ?? 'Activities' }}</strong>
                                    @if (! empty($day['body']))
                                        <p>{{ $day['body'] }}</p>
                                    @endif
                                </div>
                            </li>
                        @endforeach
                    </ol>
                @elseif ($package->itinerary)
                    <h3 class="detail-section-title">Itinerary</h3>
                    <div class="detail-prose">{!! nl2br(e($package->itinerary)) !!}</div>
                @endif

                <div class="detail-split">
                    @if ($package->inclusions)
                        <div>
                            <h3 class="detail-section-title">Inclusions</h3>
                            <div class="detail-prose">{!! nl2br(e($package->inclusions)) !!}</div>
                        </div>
                    @endif
                    @if ($package->exclusions)
                        <div>
                            <h3 class="detail-section-title">Exclusions</h3>
                            <div class="detail-prose">{!! nl2br(e($package->exclusions)) !!}</div>
                        </div>
                    @endif
                </div>

                @if ($mapUrl)
                    <h3 class="detail-section-title">Map</h3>
                    <div class="package-map">
                        <iframe src="{{ $mapUrl }}" title="Map for {{ $package->title }}" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
                    </div>
                @endif

                <div class="price-row package-price-banner">
                    @if ($package->price_original > $package->price_discounted)
                        <span class="price-old">₹{{ number_format($package->price_original, 0) }}</span>
                    @endif
                    <span class="price-new">₹{{ number_format($package->price_discounted, 0) }}</span>
                    <span class="meta">({{ $package->price_unit }})</span>
                </div>
                @if ($package->book_advance_amount)
                    <p class="meta">Book with just ₹{{ number_format($package->book_advance_amount, 0) }}</p>
                @endif
                @if ($package->valid_till && $package->valid_till->isFuture())
                    @include('partials.offer-countdown', ['endsAt' => $package->valid_till->endOfDay(), 'label' => 'Seasonal offer ends in'])
                @endif
            </article>

            <aside class="booking-panel" id="package-enquiry">
                <div
                    class="price-calculator"
                    data-package-calculator
                    data-package-id="{{ $package->id }}"
                    data-adult-price="{{ (float) $package->price_discounted }}"
                    data-child-percent="{{ (int) ($package->child_price_percent ?? 70) }}"
                    data-per-couple="{{ $package->usesPerCouplePricing() ? '1' : '0' }}"
                    data-price-unit="{{ e($package->price_unit) }}"
                    data-fixed-advance="{{ $package->book_advance_amount ? (float) $package->book_advance_amount : '' }}"
                    data-advance-percent="{{ (int) config('payments.advance_fallback_percent', 30) }}"
                    @if ($couponsEnabled ?? false)
                        data-coupons-enabled="1"
                        data-coupon-validate-url="{{ route('coupons.validate', $package) }}"
                        data-prefill-coupon="{{ e($prefillCouponCode ?? '') }}"
                    @endif
                >
                    <h2 style="margin-top:0;">Price estimate</h2>
                    <p class="meta" style="margin-bottom:0.75rem;">Indicative total — final quote may vary after customization.</p>
                    <div class="calc-grid">
                        <div class="form-group">
                            <label>Adults</label>
                            <input class="form-control" type="number" min="1" max="20" value="2" data-calc-adults>
                        </div>
                        <div class="form-group">
                            <label>Children (5–11)</label>
                            <input class="form-control" type="number" min="0" max="20" value="0" data-calc-children>
                        </div>
                    </div>
                    @if (! empty($addons))
                        <div class="form-group">
                            <label>Optional add-ons</label>
                            <div class="addon-list">
                                @foreach ($addons as $addon)
                                    <label class="addon-item">
                                        <input type="checkbox" data-addon data-addon-slug="{{ $addon['slug'] }}" data-addon-label="{{ $addon['label'] }}" data-addon-price="{{ $addon['price'] }}" data-addon-billing="{{ $addon['billing'] }}">
                                        <span>{{ $addon['label'] }} <em>(+ ₹{{ number_format($addon['price'], 0) }} {{ str_replace('_', ' ', $addon['billing']) }})</em></span>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    @endif
                    @if ($couponsEnabled ?? false)
                        <div class="coupon-apply-box" data-coupon-box>
                            <label>Promo code</label>
                            <div class="coupon-apply-row">
                                <input class="form-control" type="text" name="coupon_code_display" placeholder="e.g. JPTRIP10" data-coupon-code-input value="{{ old('coupon_code', $prefillCouponCode ?? '') }}" autocomplete="off">
                                <button type="button" class="btn btn-outline" data-coupon-apply-btn>Apply</button>
                            </div>
                            <p class="meta coupon-apply-msg" data-coupon-message hidden></p>
                        </div>
                    @endif
                    <p class="calc-total" data-calc-total>₹0</p>
                    <p class="meta calc-discount" data-calc-discount hidden></p>
                    <p class="meta calc-breakdown" data-calc-breakdown></p>
                </div>

                @if ($paymentsEnabled ?? false)
                    <h2>Pay advance online</h2>
                    @if ($customerCanPay ?? false)
                        <p class="meta">Logged in as {{ auth()->user()->name }}. Advance uses your price estimate above; receipt is emailed after payment.</p>
                        <div
                            class="payment-advance-box"
                            data-package-payment
                            data-order-url="{{ route('account.payments.order', $package) }}"
                            data-verify-url="{{ route('account.payments.verify') }}"
                        >
                            <p class="meta">Advance due: <strong data-calc-advance>—</strong></p>
                            <button type="button" class="btn btn-primary" style="width:100%;" data-pay-advance-btn disabled>Pay advance with Razorpay</button>
                        </div>
                    @else
                        <p class="meta"><a href="{{ route('login', ['redirect' => url()->current()]) }}">Login</a> or <a href="{{ route('register') }}">register</a> to pay package advance online.</p>
                    @endif
                @endif

                <h2>Book / Enquire</h2>
                <form method="post" action="{{ route('bookings.store') }}" data-enquiry-form id="package-enquiry-form-id">
                    @csrf
                    <input type="hidden" name="inquiry_type" value="tour">
                    <input type="hidden" name="tour_package_id" value="{{ $package->id }}">
                    <div class="form-group">
                        <label>Name</label>
                        <input class="form-control" type="text" name="name" value="{{ old('name', auth()->user()?->name) }}" required>
                        @error('name') <div class="meta" style="color:#b91c1c;">{{ $message }}</div> @enderror
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <input class="form-control" type="email" name="email" value="{{ old('email', auth()->user()?->email) }}" required>
                        @error('email') <div class="meta" style="color:#b91c1c;">{{ $message }}</div> @enderror
                    </div>
                    <div class="form-group">
                        <label>Phone</label>
                        <input class="form-control" type="text" name="phone" value="{{ old('phone', auth()->user()?->phone) }}" required>
                        @error('phone') <div class="meta" style="color:#b91c1c;">{{ $message }}</div> @enderror
                    </div>
                    <div class="form-group">
                        <label>Travel date</label>
                        <input class="form-control" type="date" name="travel_date" value="{{ old('travel_date') }}">
                    </div>
                    <input type="hidden" name="travelers_count" value="{{ old('travelers_count', 2) }}" data-travelers-total>
                    @if ($couponsEnabled ?? false)
                        <input type="hidden" name="coupon_code" value="" data-coupon-code-hidden>
                    @endif
                    <div class="form-group">
                        <label>Message</label>
                        <textarea class="form-control" name="message" rows="4" data-enquiry-message>{{ old('message') }}</textarea>
                    </div>
                    <button class="btn btn-primary" type="submit" style="width:100%;">Submit Enquiry</button>
                </form>
            </aside>
        </div>
    </section>

    <section class="section section--alt" id="reviews">
        <div class="container reviews-section">
            <div class="section-head">
                <div>
                    <h2>Traveler reviews</h2>
                    <p>Real feedback from guests — new reviews are moderated for quality.</p>
                </div>
            </div>
            <div class="reviews-layout">
                <div class="reviews-list">
                    @forelse ($reviews as $review)
                        @include('partials.review-card', ['review' => $review])
                    @empty
                        <p class="meta">No approved reviews yet. Be the first to share your experience.</p>
                    @endforelse
                </div>
                <div class="reviews-form-panel">
                    <h3>Write a review</h3>
                    @include('partials.review-form', ['packageId' => $package->id])
                </div>
            </div>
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

@push('scripts')
    <script src="{{ asset('js/package-detail.js') }}" defer></script>
    @if (($customerCanPay ?? false))
        <script src="https://checkout.razorpay.com/v1/checkout.js" defer></script>
        <script src="{{ asset('js/package-payment.js') }}" defer></script>
    @endif
@endpush