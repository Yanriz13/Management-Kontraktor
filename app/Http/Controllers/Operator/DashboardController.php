<?php

namespace App\Http\Controllers\Operator;

use App\Http\Controllers\Controller;
use App\Models\AssemblyWorkOrder;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'my_awo' => AssemblyWorkOrder::where('operator_id', auth()->id())->count(),
            'in_progress' => AssemblyWorkOrder::where('operator_id', auth()->id())->where('status', 'in_progress')->count(),
            'completed_today' => AssemblyWorkOrder::where('operator_id', auth()->id())->where('status', 'completed')->whereDate('completed_at', today())->count(),
            'available_awo' => AssemblyWorkOrder::where('status', 'approved')->whereNull('operator_id')->count(),
        ];

        $myWorkOrders = AssemblyWorkOrder::with('bom')->where('operator_id', auth()->id())
            ->whereIn('status', ['approved', 'in_progress'])->latest()->get();

        return view('operator.dashboard', compact('stats', 'myWorkOrders'));
    }
}
