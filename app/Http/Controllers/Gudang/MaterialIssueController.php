<?php

namespace App\Http\Controllers\Gudang;

use App\Http\Controllers\Controller;
use App\Models\Location;
use App\Models\Material;
use App\Models\MaterialIssue;
use App\Models\StockLocation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MaterialIssueController extends Controller
{
    public function index(Request $request)
    {
        $query = MaterialIssue::with('creator');
        if ($request->filled('status')) $query->where('status', $request->status);
        $issues = $query->latest()->paginate(3)->withQueryString();
        return view('gudang.material-keluar.index', compact('issues'));
    }

    public function create()
    {
        $materials = Material::where('status', 'active')->with('stockLocations.location')->get();
        $locations = Location::where('status', 'active')->get();
        $docNumber = 'MI-' . date('Ymd') . '-' . str_pad(MaterialIssue::whereDate('created_at', today())->count() + 1, 4, '0', STR_PAD_LEFT);
        return view('gudang.material-keluar.create', compact('materials', 'locations', 'docNumber'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'document_number' => 'required|unique:material_issues,document_number',
            'issue_date' => 'required|date',
            'type' => 'required|in:production,return,adjustment,other',
            'items' => 'required|array|min:1',
            'items.*.material_id' => 'required|exists:materials,id',
            'items.*.location_id' => 'required|exists:locations,id',
            'items.*.quantity' => 'required|numeric|min:0.0001',
        ]);

        DB::transaction(function () use ($request) {
            $issue = MaterialIssue::create([
                ...$request->only(['document_number', 'reference_number', 'issue_date', 'notes', 'type']),
                'status' => 'draft',
                'created_by' => auth()->id(),
            ]);
            foreach ($request->items as $item) {
                $issue->items()->create($item);
            }
            activity()->causedBy(auth()->user())->performedOn($issue)->log("Material Keluar '{$issue->document_number}' dibuat");
        });

        return redirect()->route('gudang.material-keluar.index')->with('success', 'Material keluar berhasil dibuat.');
    }

    public function show(MaterialIssue $materialIssue)
    {
        $materialIssue->load(['items.material', 'items.location', 'creator', 'confirmedBy']);
        return view('gudang.material-keluar.show', compact('materialIssue'));
    }

    public function confirm(MaterialIssue $materialIssue)
    {
        DB::transaction(function () use ($materialIssue) {
            foreach ($materialIssue->items as $item) {
                $stock = StockLocation::where('material_id', $item->material_id)
                    ->where('location_id', $item->location_id)->first();
                if ($stock) {
                    $stock->decrement('quantity', $item->quantity);
                }
            }
            $materialIssue->update([
                'status' => 'confirmed',
                'confirmed_by' => auth()->id(),
                'confirmed_at' => now(),
            ]);
            activity()->causedBy(auth()->user())->performedOn($materialIssue)
                ->log("Material Keluar '{$materialIssue->document_number}' dikonfirmasi");
        });

        return back()->with('success', 'Material keluar dikonfirmasi. Stok telah dikurangi.');
    }
}
