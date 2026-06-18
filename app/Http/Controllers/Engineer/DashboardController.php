<?php

namespace App\Http\Controllers\Engineer;

use App\Http\Controllers\Controller;
use App\Models\Bom;
use App\Models\AssemblyWorkOrder;
use App\Models\Formula;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_bom' => Bom::count(),
            'active_bom' => Bom::where('status', 'active')->count(),
            'draft_bom' => Bom::where('status', 'draft')->count(),
            'total_awo' => AssemblyWorkOrder::count(),
            'pending_formula' => Formula::where('status', 'draft')->count(),
        ];
        $recentBoms = Bom::with('creator')->latest()->limit(5)->get();
        $recentAwo = AssemblyWorkOrder::with(['bom', 'creator'])->latest()->limit(5)->get();
        return view('engineer.dashboard', compact('stats', 'recentBoms', 'recentAwo'));
    }
}
