<?php

namespace App\Http\Controllers\QC;

use App\Http\Controllers\Controller;
use App\Models\AssemblyReturn;
use App\Models\AssemblyWorkOrder;
use App\Models\Location;
use App\Models\Material;
use App\Models\StockLocation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReturnMaterialController extends Controller
{
    public function index(Request $request)
    {
        $returns = AssemblyReturn::with(['workOrder', 'creator'])->latest()->paginate(3)->withQueryString();
        return view('qc.return-material.index', compact('returns'));
    }

    public function show(AssemblyReturn $assemblyReturn)
    {
        $assemblyReturn->load(['workOrder.bom', 'items.material', 'items.location', 'creator', 'approver']);
        return view('qc.return-material.show', compact('assemblyReturn'));
    }

    public function approve(AssemblyReturn $assemblyReturn)
    {
        DB::transaction(function () use ($assemblyReturn) {
            // Return stock
            foreach ($assemblyReturn->items as $item) {
                $stock = StockLocation::firstOrNew([
                    'material_id' => $item->material_id,
                    'location_id' => $item->location_id,
                ]);
                $stock->quantity = ($stock->quantity ?? 0) + $item->quantity;
                $stock->save();
            }
            $assemblyReturn->update([
                'status' => 'approved',
                'approved_by' => auth()->id(),
                'approved_at' => now(),
            ]);
            activity()->causedBy(auth()->user())->performedOn($assemblyReturn)->log("Return '{$assemblyReturn->document_number}' disetujui, stok dikembalikan");
        });

        return back()->with('success', 'Return material disetujui dan stok telah dikembalikan.');
    }

    public function reject(Request $request, AssemblyReturn $assemblyReturn)
    {
        $request->validate(['rejection_note' => 'required|string']);
        $assemblyReturn->update([
            'status' => 'rejected',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
            'rejection_note' => $request->rejection_note,
        ]);
        return back()->with('success', 'Return material ditolak.');
    }
}
