<?php

namespace App\Http\Controllers;

use App\Models\Review;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        if ($request->filled('website')) {
            return back()->with('success', 'Thank you! Your review was submitted for moderation.');
        }

        $validated = $request->validate([
            'tour_package_id' => 'nullable|exists:tour_packages,id',
            'category_id' => 'nullable|exists:categories,id',
            'reviewer_name' => 'required|string|max:80',
            'reviewer_location' => 'nullable|string|max:80',
            'rating' => 'required|integer|min:1|max:5',
            'title' => 'nullable|string|max:120',
            'body' => 'required|string|min:20|max:2000',
            'traveled_at' => 'nullable|date_format:Y-m|before_or_equal:'.now()->format('Y-m'),
        ]);

        if (empty($validated['tour_package_id']) && empty($validated['category_id'])) {
            return back()->withErrors(['body' => 'Invalid review target.'])->withInput();
        }

        if (! empty($validated['traveled_at'])) {
            $validated['traveled_at'] = $validated['traveled_at'].'-01';
        }

        $validated['status'] = Review::STATUS_PENDING;
        $validated['is_featured'] = false;

        Review::query()->create($validated);

        $message = 'Thank you! Your review will appear after our team approves it.';

        if (! empty($validated['tour_package_id'])) {
            $slug = \App\Models\TourPackage::query()->find($validated['tour_package_id'])?->slug;
            if ($slug) {
                return redirect()
                    ->route('packages.show', $slug)
                    ->withFragment('reviews')
                    ->with('success', $message);
            }
        }

        if (! empty($validated['category_id'])) {
            $slug = \App\Models\Category::query()->find($validated['category_id'])?->slug;
            if ($slug) {
                return redirect()
                    ->route('destinations.show', $slug)
                    ->withFragment('reviews')
                    ->with('success', $message);
            }
        }

        return back()->withFragment('reviews')->with('success', $message);
    }
}