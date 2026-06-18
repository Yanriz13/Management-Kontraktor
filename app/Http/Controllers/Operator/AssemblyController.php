<?php

namespace App\Http\Controllers\Operator;

use App\Http\Controllers\Controller;
use App\Models\AssemblyWorkOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AssemblyController extends Controller
{
    public function index(Request $request)
    {
        $myWorkOrders = AssemblyWorkOrder::with('bom')
            ->where('operator_id', auth()->id())
            ->orWhere(function ($q) {
                $q->where('status', 'approved')->whereNull('operator_id');
            })
            ->latest()->paginate(3);
        return view('operator.assembly.index', compact('myWorkOrders'));
    }

    public function show(AssemblyWorkOrder $assemblyWorkOrder)
    {
        $assemblyWorkOrder->load(['bom', 'items.material', 'items.location']);
        return view('operator.assembly.show', compact('assemblyWorkOrder'));
    }

    public function start(AssemblyWorkOrder $assemblyWorkOrder)
    {
        if ($assemblyWorkOrder->status !== 'approved') {
            return back()->with('error', 'AWO belum disetujui QC.');
        }
        $assemblyWorkOrder->update([
            'status' => 'in_progress',
            'operator_id' => auth()->id(),
            'started_at' => now(),
        ]);
        activity()->causedBy(auth()->user())->performedOn($assemblyWorkOrder)->log("AWO '{$assemblyWorkOrder->document_number}' dimulai oleh operator");
        return back()->with('success', 'Assembly dimulai.');
    }

    public function complete(Request $request, AssemblyWorkOrder $assemblyWorkOrder)
    {
        $request->validate([
            'actual_quantity' => 'required|numeric|min:0',
        ]);

        $assemblyWorkOrder->update([
            'status' => 'completed',
            'actual_quantity' => $request->actual_quantity,
            'actual_date' => now()->toDateString(),
            'completed_at' => now(),
        ]);

        activity()->causedBy(auth()->user())->performedOn($assemblyWorkOrder)->log("AWO '{$assemblyWorkOrder->document_number}' selesai");
        return redirect()->route('operator.assembly.index')->with('success', 'Assembly berhasil diselesaikan.');
    }
}
