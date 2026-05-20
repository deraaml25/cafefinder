<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function index(Request $request)
    {
        $query = Review::with(['cafe', 'user']);

        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }

        if ($request->has('cafe_id') && $request->cafe_id) {
            $query->where('cafe_id', $request->cafe_id);
        }

        $reviews = $query->latest()->paginate(15);

        return view('admin.reviews.index', compact('reviews'));
    }

    public function show(Review $review)
    {
        $review->load(['cafe', 'user']);
        return view('admin.reviews.show', compact('review'));
    }

    public function update(Request $request, Review $review)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,approved,rejected',
        ]);

        $review->update($validated);

        if ($validated['status'] === 'approved') {
            $review->cafe->calculateRating();
        }

        return redirect()->back()->with('success', 'Status review berhasil diperbarui!');
    }

    public function destroy(Review $review)
    {
        $cafe = $review->cafe;
        $review->delete();

        $cafe->calculateRating();

        return redirect()->route('admin.reviews.index')->with('success', 'Review berhasil dihapus!');
    }
}