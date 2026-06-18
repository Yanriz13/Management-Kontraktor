<?php

namespace App\Http\Controllers\Gudang;

use App\Http\Controllers\Controller;
use App\Models\Location;
use App\Models\Material;
use App\Models\MaterialReceipt;
use App\Models\MaterialReceiptItem;
use App\Models\StockLocation;
use App\Models\Vendor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MaterialReceiptController extends Controller
{
    public function index(Request $request)
    {
        $query = MaterialReceipt::with(['vendor', 'creator']);
        if ($request->filled('status')) $query->where('status', $request->status);
        if ($request->filled('search')) $query->where('document_number', 'like', "%{$request->search}%");
        $receipts = $query->latest()->paginate(3)->withQueryString();
        return view('gudang.material-masuk.index', compact('receipts'));
    }

    public function create()
    {
        $vendors = Vendor::where('status', 'active')->get();
        $materials = Material::where('status', 'active')->get();
        $locations = Location::where('status', 'active')->get();
        $docNumber = 'MR-' . date('Ymd') . '-' . str_pad(MaterialReceipt::whereDate('created_at', today())->count() + 1, 4, '0', STR_PAD_LEFT);
        return view('gudang.material-masuk.create', compact('vendors', 'materials', 'locations', 'docNumber'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'document_number' => 'required|unique:material_receipts,document_number',
            'vendor_id' => 'nullable|exists:vendors,id',
            'receipt_date' => 'required|date',
            'items' => 'required|array|min:1',
            'items.*.material_id' => 'required|exists:materials,id',
            'items.*.location_id' => 'required|exists:locations,id',
            'items.*.quantity' => 'required|numeric|min:0.0001',
            'items.*.price' => 'nullable|numeric|min:0',
        ]);

        DB::transaction(function () use ($request) {
            $receipt = MaterialReceipt::create([
                ...$request->only(['document_number', 'reference_number', 'vendor_id', 'receipt_date', 'notes']),
                'status' => 'draft',
                'created_by' => auth()->id(),
            ]);

            foreach ($request->items as $item) {
                $receipt->items()->create($item);
            }

            activity()->causedBy(auth()->user())->performedOn($receipt)->log("Material Masuk '{$receipt->document_number}' dibuat");
        });

        return redirect()->route('gudang.material-masuk.index')->with('success', 'Material masuk berhasil dibuat.');
    }

    public function show(MaterialReceipt $materialReceipt)
    {
        $materialReceipt->load(['vendor', 'items.material', 'items.location', 'creator', 'confirmedBy']);
        return view('gudang.material-masuk.show', compact('materialReceipt'));
    }

    public function confirm(MaterialReceipt $materialReceipt)
    {
        if ($materialReceipt->status !== 'draft') {
            return back()->with('error', 'Dokumen sudah dikonfirmasi atau dibatalkan.');
        }

        DB::transaction(function () use ($materialReceipt) {
            foreach ($materialReceipt->items as $item) {
                $stock = StockLocation::firstOrNew([
                    'material_id' => $item->material_id,
                    'location_id' => $item->location_id,
                ]);
                $stock->quantity = ($stock->quantity ?? 0) + $item->quantity;
                $stock->save();
            }

            $materialReceipt->update([
                'status' => 'confirmed',
                'confirmed_by' => auth()->id(),
                'confirmed_at' => now(),
            ]);

            activity()->causedBy(auth()->user())->performedOn($materialReceipt)
                ->log("Material Masuk '{$materialReceipt->document_number}' dikonfirmasi");
        });

        return back()->with('success', 'Material masuk berhasil dikonfirmasi. Stok telah diperbarui.');
    }
}
