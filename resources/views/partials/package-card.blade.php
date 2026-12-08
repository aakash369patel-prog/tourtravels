@php
    use App\Support\TourImageUrls;
    $imageUrl = TourImageUrls::resolve($package->image, TourImageUrls::package($package->slug));
@endphp

<article class="package-card card-hover">
    <div class="thumb">
        <img src="{{ $imageUrl }}" alt="{{ $package->title }}" loading="lazy">
        @if ($package->discount_percent > 0)
            <span class="badge">{{ $package->discount_percent }}% OFF</span>
        @endif
        @if ($package->valid_till && $package->valid_till->isFuture() && $package->valid_till->lte(now()->addDays(30)))
            <span class="badge badge-flash">Limited time</span>
        @endif
        @if ($package->hasTrainCombo())
            <span class="badge badge-combo">Train + Tour</span>
        @endif
        @if ($package->is_customizable)
            <span class="badge" style="left:auto;right:0.65rem;background:#10b981;color:#fff;">Customizable</span>
        @endif
    </div>
    <div class="package-body">
        <h3><a href="{{ route('packages.show', $package->slug) }}">{{ $package->title }}</a></h3>
        @php $avg = $package->averageRating(); $rc = $package->approvedReviewsCount(); @endphp
        @if ($rc > 0 && $avg)
            <div class="package-card-rating meta">
                @include('partials.star-rating', ['rating' => $avg, 'size' => 'sm'])
                {{ number_format($avg, 1) }} ({{ $rc }})
            </div>
        @endif
        <div class="meta">
            @if ($package->duration_label)
                {{ $package->duration_label }}
            @endif
            @if ($package->departure_city)
                • Ex-{{ $package->departure_city }}
            @endif
        </div>
        @if (! empty($package->destinations))
            <div class="destinations">
                @foreach ($package->destinations as $dest)
                    {{ $dest['nights'] ?? '' }}{{ isset($dest['nights']) ? 'N ' : '' }}{{ $dest['name'] }}@if (! $loop->last) • @endif
                @endforeach
            </div>
        @endif
        <div class="price-row">
            @if ($package->price_original > $package->price_discounted)
                <span class="price-old">₹{{ number_format($package->price_original, 0) }}</span>
            @endif
            <span class="price-new">₹{{ number_format($package->price_discounted, 0) }}</span>
            <span class="meta">({{ $package->price_unit }})</span>
            @if ($package->savings_amount > 0)
                <span class="save-pill">SAVE ₹{{ number_format($package->savings_amount, 0) }}</span>
            @endif
        </div>
        <a href="{{ route('packages.show', $package->slug) }}" class="btn btn-outline" style="margin-top:0.5rem;width:fit-content;">View Details</a>
    </div>
</article>