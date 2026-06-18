<?php

namespace App\Http\Controllers\QC;

use App\Http\Controllers\Controller;
use App\Models\AssemblyWorkOrder;
use App\Models\Formula;
use App\Models\AssemblyReturn;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'pending_awo' => AssemblyWorkOrder::where('status', 'draft')->count(),
            'pending_formula' => Formula::where('status', 'draft')->count(),
            'pending_return' => AssemblyReturn::where('status', 'draft')->count(),
            'approved_today' => AssemblyWorkOrder::where('status', 'approved')->whereDate('approved_at', today())->count(),
        ];
        $pendingAwo = AssemblyWorkOrder::with(['bom', 'creator'])->where('status', 'draft')->latest()->limit(5)->get();
        return view('qc.dashboard', compact('stats', 'pendingAwo'));
    }
}
