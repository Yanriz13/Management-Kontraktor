<?php

namespace App\Http\Controllers\Engineer;

use App\Http\Controllers\Controller;
use App\Models\Formula;
use App\Models\Material;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FormulaController extends Controller
{
    public function index(Request $request)
    {
        $query = Formula::with('creator');
        if ($request->filled('status')) $query->where('status', $request->status);
        $formulas = $query->latest()->paginate(3)->withQueryString();
        return view('engineer.formula.index', compact('formulas'));
    }

    public function create()
    {
        $materials = Material::where('status', 'active')->get();
        $code = 'FRM-' . date('Ym') . '-' . str_pad(Formula::whereYear('created_at', date('Y'))->count() + 1, 4, '0', STR_PAD_LEFT);
        return view('engineer.formula.create', compact('materials', 'code'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'code' => 'required|string|unique:formulas,code',
            'name' => 'required|string|max:255',
            'items' => 'required|array|min:1',
            'items.*.material_id' => 'required|exists:materials,id',
            'items.*.quantity' => 'required|numeric|min:0.0001',
            'items.*.unit' => 'required|string',
        ]);

        DB::transaction(function () use ($request) {
            $formula = Formula::create([
                'code' => $request->code,
                'name' => $request->name,
                'description' => $request->description,
                'status' => 'draft',
                'created_by' => auth()->id(),
            ]);
            foreach ($request->items as $item) {
                $formula->items()->create($item);
            }
            activity()->causedBy(auth()->user())->performedOn($formula)->log("Formula '{$formula->name}' dibuat oleh engineer");
        });

        return redirect()->route('engineer.formula.index')->with('success', 'Formula berhasil dibuat dan menunggu persetujuan QC.');
    }

    public function show(Formula $formula)
    {
        $formula->load(['items.material', 'creator', 'approver']);
        return view('engineer.formula.show', compact('formula'));
    }

    public function edit(Formula $formula)
    {
        if (in_array($formula->status, ['approved', 'active'])) {
            return back()->with('error', 'Formula yang sudah disetujui tidak dapat diedit.');
        }
        $materials = Material::where('status', 'active')->get();
        $formula->load('items.material');
        return view('engineer.formula.edit', compact('formula', 'materials'));
    }

    public function update(Request $request, Formula $formula)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'items' => 'required|array|min:1',
        ]);
        DB::transaction(function () use ($request, $formula) {
            $formula->update($request->only(['name', 'description']));
            $formula->update(['status' => 'draft']); // reset ke draft setelah edit
            $formula->items()->delete();
            foreach ($request->items as $item) {
                $formula->items()->create($item);
            }
        });
        return redirect()->route('engineer.formula.index')->with('success', 'Formula berhasil diperbarui.');
    }

    public function destroy(Formula $formula)
    {
        if (in_array($formula->status, ['approved', 'active'])) {
            return back()->with('error', 'Formula yang sudah disetujui tidak dapat dihapus.');
        }
        $formula->delete();
        return redirect()->route('engineer.formula.index')->with('success', 'Formula berhasil dihapus.');
    }
}
