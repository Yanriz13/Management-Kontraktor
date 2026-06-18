<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\AssemblyWorkOrder;
use App\Models\Material;
use App\Models\MaterialReceipt;
use App\Models\User;
use App\Models\Vendor;
use Illuminate\Http\Request;
use Spatie\Activitylog\Models\Activity;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_users' => User::count(),
            'total_vendors' => Vendor::count(),
            'total_materials' => Material::count(),
            'active_awo' => AssemblyWorkOrder::whereIn('status', ['approved', 'in_progress'])->count(),
            'pending_approvals' => AssemblyWorkOrder::where('status', 'draft')->count(),
            'receipts_today' => MaterialReceipt::whereDate('created_at', today())->count(),
        ];

        $recentActivities = Activity::with('causer')->latest()->limit(10)->get();
        $recentAwo = AssemblyWorkOrder::with(['bom', 'creator'])->latest()->limit(5)->get();

        return view('super-admin.dashboard', compact('stats', 'recentActivities', 'recentAwo'));
    }

    public function monitoring()
    {
        $activities = \Spatie\Activitylog\Models\Activity::with('causer')->latest()->paginate(3);
        return view('super-admin.monitoring', compact('activities'));
    }
}
