<?php

namespace App\Http\Middleware;

use App\Models\License;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckLicense
{
    /**
     * Handle an incoming request.
     * License Gatekeeper - memvalidasi lisensi aplikasi
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Super admin bypass license check
        if (auth()->check() && auth()->user()->hasRole('super-admin')) {
            return $next($request);
        }

        $licenseKey = config('app.license_key') ?? env('LICENSE_KEY');

        if (!$licenseKey) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Lisensi tidak ditemukan. Hubungi administrator.'], 403);
            }
            return redirect()->route('license.invalid')
                ->with('error', 'Lisensi tidak ditemukan. Hubungi administrator.');
        }

        $license = License::where('license_key', $licenseKey)
            ->where('is_active', true)
            ->first();

        if (!$license) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Lisensi tidak valid.'], 403);
            }
            return redirect()->route('license.invalid')
                ->with('error', 'Lisensi tidak valid.');
        }

        if ($license->isExpired()) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Lisensi telah kedaluwarsa.'], 403);
            }
            return redirect()->route('license.expired')
                ->with('error', 'Lisensi telah kedaluwarsa pada ' . $license->expired_at->format('d/m/Y') . '.');
        }

        // Share license to all views
        view()->share('currentLicense', $license);

        return $next($request);
    }
}
