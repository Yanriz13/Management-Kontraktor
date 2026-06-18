<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Material;
use App\Models\Vendor;
use Illuminate\Http\Request;

class MaterialController extends Controller
{
    public function index(Request $request)
    {
        $query = Material::with(['vendor', 'stockLocations']);
        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('name', 'like', "%{$request->search}%")
                  ->orWhere('code', 'like', "%{$request->search}%");
            });
        }
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        $materials = $query->latest()->paginate(3)->withQueryString();
        $categories = Material::select('category')->distinct()->whereNotNull('category')->pluck('category');
        return view('super-admin.materials.index', compact('materials', 'categories'));
    }

    public function create()
    {
        $vendors = Vendor::where('status', 'active')->get();
        return view('super-admin.materials.create', compact('vendors'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'code' => 'required|string|unique:materials,code|max:30',
            'name' => 'required|string|max:255',
            'category' => 'nullable|string|max:100',
            'unit' => 'required|string|max:20',
            'price' => 'nullable|numeric|min:0',
            'min_stock' => 'nullable|integer|min:0',
            'vendor_id' => 'nullable|exists:vendors,id',
            'status' => 'required|in:active,inactive',
        ]);
        $material = Material::create($request->all());
        activity()->causedBy(auth()->user())->performedOn($material)->log("Material '{$material->name}' dibuat");
        return redirect()->route('super-admin.materials.index')->with('success', 'Material berhasil ditambahkan.');
    }

    public function edit(Material $material)
    {
        $vendors = Vendor::where('status', 'active')->get();
        return view('super-admin.materials.edit', compact('material', 'vendors'));
    }

    public function update(Request $request, Material $material)
    {
        $request->validate([
            'code' => "required|string|unique:materials,code,{$material->id}|max:30",
            'name' => 'required|string|max:255',
            'category' => 'nullable|string|max:100',
            'unit' => 'required|string|max:20',
            'price' => 'nullable|numeric|min:0',
            'min_stock' => 'nullable|integer|min:0',
            'vendor_id' => 'nullable|exists:vendors,id',
            'status' => 'required|in:active,inactive',
        ]);
        $material->update($request->all());
        activity()->causedBy(auth()->user())->performedOn($material)->log("Material '{$material->name}' diupdate");
        return redirect()->route('super-admin.materials.index')->with('success', 'Material berhasil diperbarui.');
    }

    public function destroy(Material $material)
    {
        activity()->causedBy(auth()->user())->log("Material '{$material->name}' dihapus");
        $material->delete();
        return redirect()->route('super-admin.materials.index')->with('success', 'Material berhasil dihapus.');
    }
}
