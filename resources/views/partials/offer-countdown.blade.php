@php
    /** @var \Illuminate\Support\Carbon|null $endsAt */
@endphp
@if (($endsAt ?? null) && $endsAt->isFuture())
    <div class="offer-countdown" data-offer-countdown data-ends-at="{{ $endsAt->toIso8601String() }}">
        @if (! empty($label))
            <span class="offer-countdown__label">{{ $label }}</span>
        @endif
        <span class="offer-countdown__timer" data-countdown-text aria-live="polite">--</span>
    </div>
@endif