<form class="review-form" method="post" action="{{ route('reviews.store') }}">
    @csrf
    @if (! empty($packageId))
        <input type="hidden" name="tour_package_id" value="{{ $packageId }}">
    @endif
    @if (! empty($categoryId))
        <input type="hidden" name="category_id" value="{{ $categoryId }}">
    @endif
    <div class="hp-field" aria-hidden="true">
        <label>Website</label>
        <input type="text" name="website" tabindex="-1" autocomplete="off">
    </div>
    <div class="form-group">
        <span class="form-label" id="review-rating-label">Your rating</span>
        <div class="rating-input rating-input--stars" role="radiogroup" aria-labelledby="review-rating-label">
            @for ($i = 5; $i >= 1; $i--)
                @php $ratingId = 'review-rating-' . ($packageId ?? $categoryId ?? 'x') . '-' . $i; @endphp
                <input
                    type="radio"
                    name="rating"
                    id="{{ $ratingId }}"
                    value="{{ $i }}"
                    @checked((int) old('rating') === $i)
                    required
                >
                <label for="{{ $ratingId }}" title="{{ $i }} star{{ $i === 1 ? '' : 's' }}">
                    <span aria-hidden="true">★</span>
                </label>
            @endfor
        </div>
        @error('rating') <div class="form-error">{{ $message }}</div> @enderror
    </div>
    <div class="form-row form-row--2">
        <div class="form-group">
            <label class="form-label" for="reviewer_name">Your name</label>
            <input class="form-control" id="reviewer_name" type="text" name="reviewer_name" value="{{ old('reviewer_name') }}" required maxlength="80" autocomplete="name">
            @error('reviewer_name') <div class="form-error">{{ $message }}</div> @enderror
        </div>
        <div class="form-group">
            <label class="form-label" for="reviewer_location">City <span class="form-label-optional">(optional)</span></label>
            <input class="form-control" id="reviewer_location" type="text" name="reviewer_location" value="{{ old('reviewer_location') }}" maxlength="80" placeholder="e.g. Pune" autocomplete="address-level2">
        </div>
    </div>
    <div class="form-group">
        <label class="form-label" for="review_title">Review title <span class="form-label-optional">(optional)</span></label>
        <input class="form-control" id="review_title" type="text" name="title" value="{{ old('title') }}" maxlength="120">
    </div>
    <div class="form-group">
        <label class="form-label" for="review_body">Your experience</label>
        <textarea class="form-control" id="review_body" name="body" rows="4" required minlength="20" maxlength="2000" placeholder="Share what you liked about hotels, transport, and sightseeing…">{{ old('body') }}</textarea>
        @error('body') <div class="form-error">{{ $message }}</div> @enderror
    </div>
    <div class="form-group">
        <label class="form-label" for="review_traveled_at">Travel month <span class="form-label-optional">(optional)</span></label>
        <input class="form-control" id="review_traveled_at" type="month" name="traveled_at" value="{{ old('traveled_at') }}">
    </div>
    <p class="review-form-note meta">Reviews are moderated before they appear on the site.</p>
    <button type="submit" class="btn btn-primary review-form-submit">Submit review</button>
</form>