<?php

namespace App\Http\Controllers\LicenseManager;

use App\Http\Controllers\Controller;
use App\Models\License;
use App\Models\LicenseActivation;
use Illuminate\Http\Request;

class ActivationController extends Controller
{
    public function index()
    {
        $activations = LicenseActivation::with(['license', 'activatedBy'])->latest()->paginate(3);
        return view('license-manager.aktivasi.index', compact('activations'));
    }

    public function create()
    {
        $licenses = License::where('is_active', true)->where('expired_at', '>=', today())->get();
        return view('license-manager.aktivasi.create', compact('licenses'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'license_id' => 'required|exists:licenses,id',
            'device_name' => 'required|string|max:100',
            'device_id' => 'nullable|string|max:100',
        ]);

        $license = License::findOrFail($request->license_id);
        if ($license->active_activations_count >= $license->max_users) {
            return back()->with('error', "Batas maksimal aktivasi ({$license->max_users}) telah tercapai.");
        }

        LicenseActivation::create([
            ...$request->only(['license_id', 'device_name', 'device_id']),
            'ip_address' => $request->ip(),
            'status' => 'active',
            'activated_at' => now(),
            'activated_by' => auth()->id(),
        ]);

        activity()->causedBy(auth()->user())->log("License '{$license->license_key}' diaktivasi untuk '{$request->device_name}'");
        return redirect()->route('license-manager.aktivasi.index')->with('success', 'Aktivasi berhasil.');
    }

    public function revoke(LicenseActivation $licenseActivation)
    {
        $licenseActivation->update(['status' => 'revoked', 'revoked_at' => now()]);
        activity()->causedBy(auth()->user())->log("Aktivasi license '{$licenseActivation->license->license_key}' dicabut");
        return back()->with('success', 'Aktivasi berhasil dicabut.');
    }
}
