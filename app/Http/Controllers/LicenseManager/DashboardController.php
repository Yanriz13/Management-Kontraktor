<?php

namespace App\Http\Controllers\LicenseManager;

use App\Http\Controllers\Controller;
use App\Models\License;
use App\Models\LicenseActivation;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_licenses' => License::count(),
            'active_licenses' => License::where('is_active', true)->where('expired_at', '>=', today())->count(),
            'expired_licenses' => License::where('expired_at', '<', today())->count(),
            'total_activations' => LicenseActivation::where('status', 'active')->count(),
        ];
        $licenses = License::latest()->limit(5)->get();
        return view('license-manager.dashboard', compact('stats', 'licenses'));
    }
}
