<?php

namespace App\Http\Controllers\LicenseManager;

use App\Http\Controllers\Controller;
use App\Models\License;
use Illuminate\Http\Request;

class LicenseKeyController extends Controller
{
    public function index(Request $request)
    {
        $query = License::with('creator');
        if ($request->filled('status')) {
            if ($request->status === 'active') {
                $query->where('is_active', true)->where('expired_at', '>=', today());
            } elseif ($request->status === 'expired') {
                $query->where('expired_at', '<', today());
            } elseif ($request->status === 'inactive') {
                $query->where('is_active', false);
            }
        }
        $licenses = $query->latest()->paginate(3)->withQueryString();
        return view('license-manager.license-key.index', compact('licenses'));
    }

    public function show(License $license)
    {
        $license->load(['activations.activatedBy', 'creator']);
        return view('license-manager.license-key.show', compact('license'));
    }
}
