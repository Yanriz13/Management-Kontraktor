<?php

namespace App\Http\Controllers\Engineer;

use App\Http\Controllers\Controller;
use App\Models\AssemblyWorkOrder;
use App\Models\AssemblyWorkOrderItem;
use App\Models\Bom;
use App\Models\Location;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AssemblyWorkOrderController extends Controller
{
    public function index(Request $request)
    {
        $query = AssemblyWorkOrder::with(['bom', 'creator']);
        if ($request->filled('status')) $query->where('status', $request->status);
        $workOrders = $query->latest()->paginate(3)->withQueryString();
        return view('engineer.awo.index', compact('workOrders'));
    }

    public function create()
    {
        $boms = Bom::where('status', 'active')->get();
        $locations = Location::where('status', 'active')->get();
        $docNumber = 'AWO-' . date('Ymd') . '-' . str_pad(AssemblyWorkOrder::whereDate('created_at', today())->count() + 1, 4, '0', STR_PAD_LEFT);
        return view('engineer.awo.create', compact('boms', 'locations', 'docNumber'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'document_number' => 'required|unique:assembly_work_orders,document_number',
            'bom_id' => 'required|exists:boms,id',
            'planned_quantity' => 'required|numeric|min:0.0001',
            'planned_date' => 'required|date',
        ]);

        DB::transaction(function () use ($request) {
            $bom = Bom::with('items.material')->findOrFail($request->bom_id);
            $defaultLocation = Location::where('status', 'active')->first();

            $awo = AssemblyWorkOrder::create([
                ...$request->only(['document_number', 'bom_id', 'planned_quantity', 'planned_date', 'notes']),
                'status' => 'draft',
                'qr_code' => Str::uuid()->toString(),
                'created_by' => auth()->id(),
            ]);

            // Auto-create items from BOM
            foreach ($bom->items as $bomItem) {
                $awo->items()->create([
                    'material_id' => $bomItem->material_id,
                    'location_id' => $defaultLocation?->id ?? 1,
                    'planned_quantity' => $bomItem->quantity * $request->planned_quantity,
                    'actual_quantity' => 0,
                    'unit' => $bomItem->unit,
                ]);
            }

            activity()->causedBy(auth()->user())->performedOn($awo)->log("AWO '{$awo->document_number}' dibuat");
        });

        return redirect()->route('engineer.awo.index')->with('success', 'Assembly Work Order berhasil dibuat.');
    }

    public function show(AssemblyWorkOrder $assemblyWorkOrder)
    {
        $assemblyWorkOrder->load(['bom', 'items.material', 'items.location', 'creator', 'approver', 'operator', 'returns']);
        return view('engineer.awo.show', compact('assemblyWorkOrder'));
    }

    public function edit(AssemblyWorkOrder $assemblyWorkOrder)
    {
        if ($assemblyWorkOrder->status !== 'draft') {
            return back()->with('error', 'Hanya AWO dengan status draft yang dapat diedit.');
        }
        $boms = Bom::where('status', 'active')->get();
        return view('engineer.awo.edit', compact('assemblyWorkOrder', 'boms'));
    }

    public function update(Request $request, AssemblyWorkOrder $assemblyWorkOrder)
    {
        if ($assemblyWorkOrder->status !== 'draft') {
            return back()->with('error', 'Hanya AWO dengan status draft yang dapat diedit.');
        }

        $request->validate([
            'planned_quantity' => 'required|numeric|min:0.0001',
            'planned_date' => 'required|date',
        ]);

        DB::transaction(function () use ($request, $assemblyWorkOrder) {
            $assemblyWorkOrder->update([
                'planned_quantity' => $request->planned_quantity,
                'planned_date' => $request->planned_date,
                'notes' => $request->notes,
            ]);

            // Update item planned quantities based on the new parent planned_quantity
            $bom = $assemblyWorkOrder->bom;
            foreach ($assemblyWorkOrder->items as $item) {
                $bomItem = $bom->items()->where('material_id', $item->material_id)->first();
                if ($bomItem) {
                    $item->update([
                        'planned_quantity' => $bomItem->quantity * $request->planned_quantity,
                    ]);
                }
            }

            activity()->causedBy(auth()->user())->performedOn($assemblyWorkOrder)->log("AWO '{$assemblyWorkOrder->document_number}' diperbarui");
        });

        return redirect()->route('engineer.awo.index')->with('success', 'Assembly Work Order berhasil diperbarui.');
    }

    public function destroy(AssemblyWorkOrder $assemblyWorkOrder)
    {
        if ($assemblyWorkOrder->status !== 'draft') {
            return back()->with('error', 'Hanya AWO dengan status draft yang dapat dihapus.');
        }

        DB::transaction(function () use ($assemblyWorkOrder) {
            $assemblyWorkOrder->items()->delete();
            $assemblyWorkOrder->delete();
            activity()->causedBy(auth()->user())->performedOn($assemblyWorkOrder)->log("AWO '{$assemblyWorkOrder->document_number}' dihapus");
        });

        return redirect()->route('engineer.awo.index')->with('success', 'Assembly Work Order berhasil dihapus.');
    }
}
