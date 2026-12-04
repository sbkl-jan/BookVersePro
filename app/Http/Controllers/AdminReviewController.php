<?php

namespace App\Http\Controllers;

use App\Models\Review;

class AdminReviewController extends Controller
{
    public function index()
    {
        $reviews = Review::with(['user', 'book'])
            ->latest()
            ->paginate(15);

        $pendingReviews = Review::where('is_approved', false)->count();

        return view('admin.reviews.index', compact(
            'reviews',
            'pendingReviews'
        ));
    }

    public function approve(Review $review)
    {
        $review->update([
            'is_approved' => true,
        ]);

        return redirect()
            ->route('admin.reviews.index')
            ->with('success', 'Review approved successfully.');
    }

    public function destroy(Review $review)
    {
        $review->delete();

        return redirect()
            ->route('admin.reviews.index')
            ->with('success', 'Review deleted successfully.');
    }
}
