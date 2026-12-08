@extends('layouts.admin')

@section('title', 'Reviews')

@section('content')
    <h1>Reviews & testimonials</h1>
    <p class="meta">Approve guest reviews before they appear on packages, destinations, and the homepage.</p>

    <div style="display:flex;gap:0.5rem;flex-wrap:wrap;margin:1rem 0;">
        <a href="{{ route('admin.reviews.index') }}" class="btn @if ($status === '') btn-primary @else btn-outline @endif">All</a>
        <a href="{{ route('admin.reviews.index', ['status' => 'pending']) }}" class="btn @if ($status === 'pending') btn-primary @else btn-outline @endif">Pending ({{ $counts['pending'] }})</a>
        <a href="{{ route('admin.reviews.index', ['status' => 'approved']) }}" class="btn @if ($status === 'approved') btn-primary @else btn-outline @endif">Approved ({{ $counts['approved'] }})</a>
        <a href="{{ route('admin.reviews.index', ['status' => 'rejected']) }}" class="btn @if ($status === 'rejected') btn-primary @else btn-outline @endif">Rejected ({{ $counts['rejected'] }})</a>
    </div>

    <div style="display:grid;gap:0.75rem;">
        @forelse ($reviews as $review)
            <div style="background:#fff;border:1px solid var(--border);border-radius:0.75rem;padding:1rem;">
                <div style="display:flex;justify-content:space-between;gap:1rem;flex-wrap:wrap;">
                    <div>
                        @include('partials.star-rating', ['rating' => $review->rating, 'size' => 'sm'])
                        <strong style="display:block;margin-top:0.35rem;">{{ $review->title ?: 'Review' }}</strong>
                        <p style="margin:0.35rem 0;">{{ $review->body }}</p>
                        <p class="meta" style="margin:0;">
                            {{ $review->reviewer_name }}
                            @if ($review->reviewer_location) · {{ $review->reviewer_location }} @endif
                            · {{ ucfirst($review->status) }}
                            @if ($review->tourPackage) · Package: {{ $review->tourPackage->title }} @endif
                            @if ($review->category) · Destination: {{ $review->category->name }} @endif
                        </p>
                    </div>
                    <div style="min-width:200px;">
                        <form method="post" action="{{ route('admin.reviews.update', $review) }}" style="display:grid;gap:0.5rem;">
                            @csrf
                            @method('PATCH')
                            <select name="status" class="form-control">
                                <option value="pending" @selected($review->status === 'pending')>Pending</option>
                                <option value="approved" @selected($review->status === 'approved')>Approved</option>
                                <option value="rejected" @selected($review->status === 'rejected')>Rejected</option>
                            </select>
                            <label style="display:flex;gap:0.4rem;align-items:center;font-size:0.9rem;">
                                <input type="checkbox" name="is_featured" value="1" @checked($review->is_featured)> Feature on homepage
                            </label>
                            <button type="submit" class="btn btn-primary">Save</button>
                        </form>
                        <form method="post" action="{{ route('admin.reviews.destroy', $review) }}" onsubmit="return confirm('Delete this review?');" style="margin-top:0.5rem;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline" style="width:100%;">Delete</button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <p>No reviews in this list.</p>
        @endforelse
    </div>

    <span style="margin-top:1rem;display:block;">{{ $reviews->links() }}</span>
@endsection