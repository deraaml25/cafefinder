<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Cafe;
use App\Models\Review;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_cafes' => Cafe::count(),
            'total_reviews' => Review::count(),
            'total_users' => User::count(),
            'pending_reviews' => Review::where('status', 'pending')->count(),
        ];

        $recent_reviews = Review::with(['cafe', 'user'])
            ->latest()
            ->take(5)
            ->get();

        $top_cafes = Cafe::orderByDesc('average_rating')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'recent_reviews', 'top_cafes'));
    }
}