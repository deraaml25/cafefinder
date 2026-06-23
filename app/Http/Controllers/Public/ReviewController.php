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
            'rating'  => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
            'image'   => 'nullable|image|mimes:jpeg,png,jpg|max:10240',
        ]);

        $cafe = Cafe::findOrFail($cafeId);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('reviews', 'public');
        }

        Review::create([
            'cafe_id' => $cafeId,
            'user_id' => auth()->id(),
            'rating'  => $request->rating,
            'comment' => $request->comment,
            'image'   => $imagePath,
            'status'  => 'approved',
        ]);

        $cafe->calculateRating();

        return back()->with('success', 'Review berhasil ditambahkan!');
    }
}