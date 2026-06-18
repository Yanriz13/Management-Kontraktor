<?php

namespace App\Http\Controllers\Gudang;

use App\Http\Controllers\Controller;
use App\Models\StockLocation;
use App\Models\Material;
use App\Models\Location;
use Illuminate\Http\Request;

class StockLocationController extends Controller
{
    public function index(Request $request)
    {
        $query = StockLocation::with(['material.vendor', 'location']);
        if ($request->filled('location_id')) $query->where('location_id', $request->location_id);
        if ($request->filled('search')) {
            $query->whereHas('material', fn($q) => $q->where('name', 'like', "%{$request->search}%")
                ->orWhere('code', 'like', "%{$request->search}%"));
        }
        $stocks = $query->paginate(3)->withQueryString();
        $locations = Location::where('status', 'active')->get();
        return view('gudang.lokasi-stock.index', compact('stocks', 'locations'));
    }
}
