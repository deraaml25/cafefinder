<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Cafe;
use App\Models\Facility;
use Illuminate\Http\Request;

class CafeController extends Controller
{
    public function index(Request $request)
    {
        $query = Cafe::where('status', 'active');

        // Search
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                  ->orWhere('city', 'like', '%' . $search . '%')
                  ->orWhere('address', 'like', '%' . $search . '%');
            });

            // Catat pencarian ke activity log untuk laporan
            ActivityLog::record(
                'search',
                auth()->id(),
                null,
                null,
                ['keyword' => $search]
            );
        }

        // Filter by facilities
        if ($request->has('facilities') && $request->facilities) {
            $facilities = $request->facilities;
            $query->whereHas('facilities', function($q) use ($facilities) {
                $q->whereIn('facilities.id', $facilities);
            });
        }

        // Filter by price range
        if ($request->has('price_range') && $request->price_range) {
            $query->where('price_range', $request->price_range);
        }

        // Filter by rating
        if ($request->has('min_rating') && $request->min_rating) {
            $query->where('average_rating', '>=', $request->min_rating);
        }

        // Sort
        $sort = $request->get('sort', 'latest');
        switch ($sort) {
            case 'rating':
                $query->orderByDesc('average_rating');
                break;
            case 'reviews':
                $query->orderByDesc('review_count');
                break;
            case 'price_low':
                $query->orderBy('price_range');
                break;
            case 'price_high':
                $query->orderByDesc('price_range');
                break;
            default:
                $query->latest();
        }

        $cafes = $query->with('facilities')->paginate(12);
        $facilities = Facility::all();

        return view('public.cafes.index', compact('cafes', 'facilities'));
    }

    public function show($id)
    {
        $cafe = Cafe::with(['facilities', 'reviews.user'])->findOrFail($id);

        if ($cafe->status !== 'active' && !auth()->check()) {
            abort(404);
        }

        return view('public.cafes.show', compact('cafe'));
    }
}