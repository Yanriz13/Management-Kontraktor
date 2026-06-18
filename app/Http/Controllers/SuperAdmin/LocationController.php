<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Location;
use Illuminate\Http\Request;

class LocationController extends Controller
{
    public function index(Request $request)
    {
        $query = Location::query();
        if ($request->filled('search')) {
            $query->where('name', 'like', "%{$request->search}%")
                  ->orWhere('code', 'like', "%{$request->search}%");
        }
        $locations = $query->latest()->paginate(3)->withQueryString();
        return view('super-admin.locations.index', compact('locations'));
    }

    public function create()
    {
        return view('super-admin.locations.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'code' => 'required|string|unique:locations,code|max:20',
            'name' => 'required|string|max:255',
            'type' => 'required|string|in:warehouse,rack,bin,area',
            'description' => 'nullable|string',
            'status' => 'required|in:active,inactive',
        ]);
        $location = Location::create($request->all());
        activity()->causedBy(auth()->user())->performedOn($location)->log("Lokasi '{$location->name}' dibuat");
        return redirect()->route('super-admin.locations.index')->with('success', 'Lokasi berhasil ditambahkan.');
    }

    public function edit(Location $location)
    {
        return view('super-admin.locations.edit', compact('location'));
    }

    public function update(Request $request, Location $location)
    {
        $request->validate([
            'code' => "required|string|unique:locations,code,{$location->id}|max:20",
            'name' => 'required|string|max:255',
            'type' => 'required|string|in:warehouse,rack,bin,area',
            'description' => 'nullable|string',
            'status' => 'required|in:active,inactive',
        ]);
        $location->update($request->all());
        activity()->causedBy(auth()->user())->performedOn($location)->log("Lokasi '{$location->name}' diupdate");
        return redirect()->route('super-admin.locations.index')->with('success', 'Lokasi berhasil diperbarui.');
    }

    public function destroy(Location $location)
    {
        activity()->causedBy(auth()->user())->log("Lokasi '{$location->name}' dihapus");
        $location->delete();
        return redirect()->route('super-admin.locations.index')->with('success', 'Lokasi berhasil dihapus.');
    }
}
