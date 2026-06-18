<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Vendor;
use Illuminate\Http\Request;

class VendorController extends Controller
{
    public function index(Request $request)
    {
        $query = Vendor::query();
        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('name', 'like', "%{$request->search}%")
                  ->orWhere('code', 'like', "%{$request->search}%");
            });
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        $vendors = $query->latest()->paginate(3)->withQueryString();
        return view('super-admin.vendors.index', compact('vendors'));
    }

    public function create()
    {
        return view('super-admin.vendors.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'code' => 'required|string|unique:vendors,code|max:20',
            'name' => 'required|string|max:255',
            'contact_person' => 'nullable|string|max:100',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:100',
            'address' => 'nullable|string',
            'status' => 'required|in:active,inactive',
        ]);
        $vendor = Vendor::create($request->all());
        activity()->causedBy(auth()->user())->performedOn($vendor)->log("Vendor '{$vendor->name}' dibuat");
        return redirect()->route('super-admin.vendors.index')->with('success', 'Vendor berhasil ditambahkan.');
    }

    public function edit(Vendor $vendor)
    {
        return view('super-admin.vendors.edit', compact('vendor'));
    }

    public function update(Request $request, Vendor $vendor)
    {
        $request->validate([
            'code' => "required|string|unique:vendors,code,{$vendor->id}|max:20",
            'name' => 'required|string|max:255',
            'contact_person' => 'nullable|string|max:100',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:100',
            'address' => 'nullable|string',
            'status' => 'required|in:active,inactive',
        ]);
        $vendor->update($request->all());
        activity()->causedBy(auth()->user())->performedOn($vendor)->log("Vendor '{$vendor->name}' diupdate");
        return redirect()->route('super-admin.vendors.index')->with('success', 'Vendor berhasil diperbarui.');
    }

    public function destroy(Vendor $vendor)
    {
        activity()->causedBy(auth()->user())->log("Vendor '{$vendor->name}' dihapus");
        $vendor->delete();
        return redirect()->route('super-admin.vendors.index')->with('success', 'Vendor berhasil dihapus.');
    }
}
