<?php

namespace App\Http\Controllers\Gudang;

use App\Http\Controllers\Controller;
use App\Models\MaterialReceipt;
use App\Models\MaterialIssue;
use App\Models\StockLocation;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'receipts_today' => MaterialReceipt::whereDate('created_at', today())->count(),
            'issues_today' => MaterialIssue::whereDate('created_at', today())->count(),
            'low_stock_count' => StockLocation::whereHas('material', function ($q) {
                $q->where('min_stock', '>', 0);
            })->whereRaw('quantity < (SELECT min_stock FROM materials WHERE materials.id = material_id)')->count(),
            'pending_receipts' => MaterialReceipt::where('status', 'draft')->count(),
        ];

        $recentReceipts = MaterialReceipt::with(['vendor', 'creator'])->latest()->limit(5)->get();
        $recentIssues = MaterialIssue::with('creator')->latest()->limit(5)->get();

        return view('gudang.dashboard', compact('stats', 'recentReceipts', 'recentIssues'));
    }
}
