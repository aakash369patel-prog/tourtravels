@php
    $rating = (float) ($rating ?? 0);
    $max = 5;
    $size = $size ?? 'md';
@endphp
<span class="star-rating star-rating--{{ $size }}" aria-label="{{ $rating }} out of {{ $max }} stars">
    @for ($i = 1; $i <= $max; $i++)
        <span class="star-rating-star @if ($rating >= $i - 0.25) is-full @elseif ($rating >= $i - 0.75) is-half @endif" aria-hidden="true">★</span>
    @endfor
</span>