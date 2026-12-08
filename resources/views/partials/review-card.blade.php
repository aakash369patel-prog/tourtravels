<article class="review-card">
    <div class="review-card-head">
        @include('partials.star-rating', ['rating' => $review->rating, 'size' => 'sm'])
    </div>
    @if ($review->title)
        <h3 class="review-card-title">{{ $review->title }}</h3>
    @endif
    <p class="review-card-body">{{ $review->body }}</p>
    <p class="review-card-meta meta">
        {{ $review->reviewer_name }}
        @if ($review->reviewer_location)
            · {{ $review->reviewer_location }}
        @endif
        @if ($review->traveled_at)
            · Traveled {{ $review->traveled_at->format('M Y') }}
        @endif
        @if (! empty($showPackage) && $review->tourPackage)
            · <a href="{{ route('packages.show', $review->tourPackage->slug) }}">{{ $review->tourPackage->title }}</a>
        @endif
    </p>
</article>