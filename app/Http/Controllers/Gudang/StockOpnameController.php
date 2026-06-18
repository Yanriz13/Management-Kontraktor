<?php

namespace App\Http\Controllers\Gudang;

use App\Http\Controllers\Controller;
use App\Models\Location;
use App\Models\StockLocation;
use App\Models\StockOpname;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StockOpnameController extends Controller
{
    public function index(Request $request)
    {
        $opnames = StockOpname::with(['location', 'creator'])->latest()->paginate(3)->withQueryString();
        return view('gudang.stock-opname.index', compact('opnames'));
    }

    public function create()
    {
        $locations = Location::where('status', 'active')->get();
        $docNumber = 'SO-' . date('Ymd') . '-' . str_pad(StockOpname::whereDate('created_at', today())->count() + 1, 4, '0', STR_PAD_LEFT);
        return view('gudang.stock-opname.create', compact('locations', 'docNumber'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'document_number' => 'required|unique:stock_opnames,document_number',
            'opname_date' => 'required|date',
            'location_id' => 'required|exists:locations,id',
        ]);

        DB::transaction(function () use ($request) {
            $opname = StockOpname::create([
                ...$request->only(['document_number', 'opname_date', 'location_id', 'notes']),
                'status' => 'draft',
                'created_by' => auth()->id(),
            ]);

            // Auto-fill items from stock
            $stocks = StockLocation::where('location_id', $request->location_id)->with('material')->get();
            foreach ($stocks as $stock) {
                $opname->items()->create([
                    'material_id' => $stock->material_id,
                    'location_id' => $stock->location_id,
                    'system_quantity' => $stock->quantity,
                    'actual_quantity' => 0,
                    'difference' => 0,
                ]);
            }

            activity()->causedBy(auth()->user())->performedOn($opname)->log("Stock Opname '{$opname->document_number}' dibuat");
        });

        return redirect()->route('gudang.stock-opname.index')->with('success', 'Stock opname berhasil dibuat.');
    }

    public function show(StockOpname $stockOpname)
    {
        $stockOpname->load(['location', 'items.material', 'creator', 'completedBy']);
        return view('gudang.stock-opname.show', compact('stockOpname'));
    }
}
