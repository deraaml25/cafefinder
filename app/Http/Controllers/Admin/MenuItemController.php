<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Cafe;
use App\Models\MenuItem;
use Illuminate\Http\Request;

class MenuItemController extends Controller
{
    public function store(Request $request, Cafe $cafe)
    {
        $validated = $request->validate([
            'name'         => 'required|string|max:255',
            'description'  => 'nullable|string|max:500',
            'price'        => 'required|integer|min:0',
            'category'     => 'required|in:Minuman,Makanan,Snack,Dessert',
            'is_available' => 'boolean',
        ]);

        $validated['cafe_id']      = $cafe->id;
        $validated['is_available'] = $request->boolean('is_available', true);

        MenuItem::create($validated);

        return back()->with('menu_success', 'Menu berhasil ditambahkan!');
    }

    public function update(Request $request, Cafe $cafe, MenuItem $menuItem)
    {
        $validated = $request->validate([
            'name'         => 'required|string|max:255',
            'description'  => 'nullable|string|max:500',
            'price'        => 'required|integer|min:0',
            'category'     => 'required|in:Minuman,Makanan,Snack,Dessert',
            'is_available' => 'boolean',
        ]);

        $validated['is_available'] = $request->boolean('is_available', true);

        $menuItem->update($validated);

        return back()->with('menu_success', 'Menu berhasil diperbarui!');
    }

    public function destroy(Cafe $cafe, MenuItem $menuItem)
    {
        $menuItem->delete();
        return back()->with('menu_success', 'Menu berhasil dihapus!');
    }
}
