<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->string('status')->toString();
        $query = Review::query()->with(['tourPackage', 'category'])->latest();

        if (in_array($status, [Review::STATUS_PENDING, Review::STATUS_APPROVED, Review::STATUS_REJECTED], true)) {
            $query->where('status', $status);
        }

        return view('admin.reviews.index', [
            'reviews' => $query->paginate(25)->withQueryString(),
            'status' => $status,
            'counts' => [
                'pending' => Review::query()->where('status', Review::STATUS_PENDING)->count(),
                'approved' => Review::query()->where('status', Review::STATUS_APPROVED)->count(),
                'rejected' => Review::query()->where('status', Review::STATUS_REJECTED)->count(),
            ],
        ]);
    }

    public function update(Request $request, Review $review)
    {
        $data = $request->validate([
            'status' => 'required|string|in:'.Review::STATUS_PENDING.','.Review::STATUS_APPROVED.','.Review::STATUS_REJECTED,
            'is_featured' => 'nullable|boolean',
        ]);

        $review->update([
            'status' => $data['status'],
            'is_featured' => $request->boolean('is_featured'),
        ]);

        return back()->with('success', 'Review updated.');
    }

    public function destroy(Review $review)
    {
        $review->delete();

        return back()->with('success', 'Review deleted.');
    }
}