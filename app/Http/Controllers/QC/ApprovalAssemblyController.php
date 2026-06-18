<?php

namespace App\Http\Controllers\QC;

use App\Http\Controllers\Controller;
use App\Models\AssemblyWorkOrder;
use Illuminate\Http\Request;

class ApprovalAssemblyController extends Controller
{
    public function index(Request $request)
    {
        $query = AssemblyWorkOrder::with(['bom', 'creator']);
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        } else {
            $query->whereIn('status', ['draft', 'approved', 'rejected']);
        }
        $workOrders = $query->latest()->paginate(3)->withQueryString();
        return view('qc.approval-assembly.index', compact('workOrders'));
    }

    public function show(AssemblyWorkOrder $assemblyWorkOrder)
    {
        $assemblyWorkOrder->load(['bom.items.material', 'items.material', 'items.location', 'creator']);
        return view('qc.approval-assembly.show', compact('assemblyWorkOrder'));
    }

    public function approve(Request $request, AssemblyWorkOrder $assemblyWorkOrder)
    {
        if ($assemblyWorkOrder->status !== 'draft') {
            return back()->with('error', 'AWO tidak dalam status draft.');
        }
        $assemblyWorkOrder->update([
            'status' => 'approved',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
        ]);
        activity()->causedBy(auth()->user())->performedOn($assemblyWorkOrder)->log("AWO '{$assemblyWorkOrder->document_number}' disetujui");
        return back()->with('success', 'AWO berhasil disetujui.');
    }

    public function reject(Request $request, AssemblyWorkOrder $assemblyWorkOrder)
    {
        $request->validate(['rejection_note' => 'required|string|max:500']);
        $assemblyWorkOrder->update([
            'status' => 'rejected',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
            'rejection_note' => $request->rejection_note,
        ]);
        activity()->causedBy(auth()->user())->performedOn($assemblyWorkOrder)->log("AWO '{$assemblyWorkOrder->document_number}' ditolak");
        return back()->with('success', 'AWO berhasil ditolak.');
    }
}
