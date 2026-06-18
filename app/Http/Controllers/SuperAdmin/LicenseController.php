<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\License;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class LicenseController extends Controller
{
    public function index()
    {
        $licenses = License::with('creator')->latest()->paginate(3);
        return view('super-admin.licenses.index', compact('licenses'));
    }

    public function create()
    {
        return view('super-admin.licenses.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'company_name' => 'required|string|max:255',
            'contact_email' => 'required|email',
            'contact_phone' => 'nullable|string|max:20',
            'max_users' => 'required|integer|min:1',
            'issued_at' => 'required|date',
            'expired_at' => 'required|date|after:issued_at',
            'features' => 'nullable|array',
        ]);

        $license = License::create([
            ...$request->except('features'),
            'license_key' => 'PROBIS-' . strtoupper(Str::random(8)) . '-' . strtoupper(Str::random(8)),
            'features' => $request->features ?? [],
            'is_active' => true,
            'created_by' => auth()->id(),
        ]);

        activity()->causedBy(auth()->user())->performedOn($license)->log("License untuk '{$license->company_name}' dibuat");
        return redirect()->route('super-admin.licenses.index')->with('success', 'License berhasil dibuat.');
    }

    public function show(License $license)
    {
        $license->load(['activations.activatedBy', 'creator']);
        return view('super-admin.licenses.show', compact('license'));
    }

    public function edit(License $license)
    {
        return view('super-admin.licenses.edit', compact('license'));
    }

    public function update(Request $request, License $license)
    {
        $request->validate([
            'company_name' => 'required|string|max:255',
            'contact_email' => 'required|email',
            'max_users' => 'required|integer|min:1',
            'expired_at' => 'required|date',
            'is_active' => 'boolean',
        ]);
        $license->update($request->except(['license_key', 'created_by']));
        activity()->causedBy(auth()->user())->performedOn($license)->log("License '{$license->license_key}' diupdate");
        return redirect()->route('super-admin.licenses.index')->with('success', 'License berhasil diperbarui.');
    }

    public function destroy(License $license)
    {
        activity()->causedBy(auth()->user())->log("License '{$license->license_key}' dihapus");
        $license->delete();
        return redirect()->route('super-admin.licenses.index')->with('success', 'License berhasil dihapus.');
    }
}
