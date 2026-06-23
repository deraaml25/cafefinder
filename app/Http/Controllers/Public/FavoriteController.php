<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Cafe;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FavoriteController extends Controller
{


    /**
     * Display a listing of the user's favorite cafes.
     */
    public function index()
    {
        $user = Auth::user();
        $cafes = $user->favoriteCafes()->where('status', 'active')->with('facilities')->paginate(12);
        
        return view('public.cafes.favorites', compact('cafes'));
    }

    /**
     * Toggle the favorite status of a cafe.
     */
    public function toggle(Cafe $cafe)
    {
        $user = Auth::user();
        
        if ($user->favoriteCafes()->where('cafe_id', $cafe->id)->exists()) {
            $user->favoriteCafes()->detach($cafe->id);
            $status = 'removed';
            $message = 'Kafe dihapus dari wishlist Anda.';
        } else {
            $user->favoriteCafes()->attach($cafe->id);
            $status = 'added';
            $message = 'Kafe ditambahkan ke wishlist Anda.';
        }

        return response()->json([
            'status' => $status,
            'message' => $message,
            'active' => $status === 'added'
        ]);
    }
}
