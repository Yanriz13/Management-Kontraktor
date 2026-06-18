<?php

namespace App\Http\Controllers\QC;

use App\Http\Controllers\Controller;
use App\Models\Formula;
use Illuminate\Http\Request;

class ApprovalFormulaController extends Controller
{
    public function index(Request $request)
    {
        $query = Formula::with('creator');
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        } else {
            $query->whereIn('status', ['draft', 'approved', 'rejected']);
        }
        $formulas = $query->latest()->paginate(3)->withQueryString();
        return view('qc.approval-formula.index', compact('formulas'));
    }

    public function show(Formula $formula)
    {
        $formula->load(['items.material', 'creator']);
        return view('qc.approval-formula.show', compact('formula'));
    }

    public function approve(Formula $formula)
    {
        $formula->update([
            'status' => 'approved',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
        ]);
        activity()->causedBy(auth()->user())->performedOn($formula)->log("Formula '{$formula->name}' disetujui");
        return back()->with('success', 'Formula berhasil disetujui.');
    }

    public function reject(Request $request, Formula $formula)
    {
        $request->validate(['rejection_note' => 'required|string']);
        $formula->update([
            'status' => 'rejected',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
            'rejection_note' => $request->rejection_note,
        ]);
        activity()->causedBy(auth()->user())->performedOn($formula)->log("Formula '{$formula->name}' ditolak");
        return back()->with('success', 'Formula berhasil ditolak.');
    }
}
