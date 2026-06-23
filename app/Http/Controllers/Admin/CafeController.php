<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Cafe;
use App\Models\Facility;
use Illuminate\Http\Request;

class CafeController extends Controller
{
    public function index(Request $request)
    {
        $query = Cafe::query();

        if ($request->has('search') && $request->search) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }

        $cafes = $query->with('facilities')->latest()->paginate(10);

        return view('admin.cafes.index', compact('cafes'));
    }

    public function create()
    {
        $facilities = Facility::all();
        return view('admin.cafes.create', compact('facilities'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'required|string',
            'city' => 'required|string|max:100',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'phone' => 'nullable|string|max:20',
            'description' => 'nullable|string',
            'price_range' => 'required|in:<Rp25.000,Rp25.000-Rp50.000,Rp50.000-Rp100.000,>Rp100.000',
            'opening_hours' => 'nullable|string|max:100',
            'image' => 'nullable|url',
            'facilities' => 'array',
        ]);

        $cafe = Cafe::create($validated);

        if (isset($validated['facilities'])) {
            $cafe->facilities()->attach($validated['facilities']);
        }

        return redirect()->route('admin.cafes.index')->with('success', 'Kafe berhasil ditambahkan!');
    }

    public function show(Cafe $cafe)
    {
        $cafe->load(['facilities', 'reviews.user']);
        return view('admin.cafes.show', compact('cafe'));
    }

    public function edit(Cafe $cafe)
    {
        $facilities = Facility::all();
        $selectedFacilities = $cafe->facilities->pluck('id')->toArray();
        return view('admin.cafes.edit', compact('cafe', 'facilities', 'selectedFacilities'));
    }

    public function update(Request $request, Cafe $cafe)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'required|string',
            'city' => 'required|string|max:100',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'phone' => 'nullable|string|max:20',
            'description' => 'nullable|string',
            'price_range' => 'required|in:<Rp25.000,Rp25.000-Rp50.000,Rp50.000-Rp100.000,>Rp100.000',
            'opening_hours' => 'nullable|string|max:100',
            'image' => 'nullable|url',
            'facilities' => 'array',
        ]);

        $cafe->update($validated);

        if (isset($validated['facilities'])) {
            $cafe->facilities()->sync($validated['facilities']);
        } else {
            $cafe->facilities()->detach();
        }

        ActivityLog::record(
            'edit_cafe',
            auth()->id(),
            Cafe::class,
            $cafe->id,
            ['name' => $cafe->name]
        );

        return redirect()->route('admin.cafes.index')->with('success', 'Kafe berhasil diperbarui!');
    }

    public function destroy(Cafe $cafe)
    {
        ActivityLog::record(
            'delete_cafe',
            auth()->id(),
            Cafe::class,
            $cafe->id,
            ['name' => $cafe->name]
        );

        $cafe->delete();
        return redirect()->route('admin.cafes.index')->with('success', 'Kafe berhasil dihapus!');
    }
}