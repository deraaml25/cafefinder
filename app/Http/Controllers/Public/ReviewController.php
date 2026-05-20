<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Cafe;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function store(Request $request, $cafeId)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ]);

        $cafe = Cafe::findOrFail($cafeId);

        // Check if user already reviewed
        $existingReview = Review::where('cafe_id', $cafeId)
            ->where('user_id', auth()->id())
            ->first();

        if ($existingReview) {
            return back()->withErrors(['error' => 'Anda sudah memberikan review untuk kafe ini.']);
        }

        Review::create([
            'cafe_id' => $cafeId,
            'user_id' => auth()->id(),
            'rating' => $request->rating,
            'comment' => $request->comment,
            'status' => 'approved',
        ]);

        $cafe->calculateRating();

        return back()->with('success', 'Review berhasil ditambahkan!');
    }
}