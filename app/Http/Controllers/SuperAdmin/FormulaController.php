<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Formula;
use App\Models\Material;
use Illuminate\Http\Request;

class FormulaController extends Controller
{
    public function index(Request $request)
    {
        $query = Formula::with('creator');
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        $formulas = $query->latest()->paginate(3)->withQueryString();
        return view('super-admin.formulas.index', compact('formulas'));
    }

    public function create()
    {
        $materials = Material::where('status', 'active')->get();
        return view('super-admin.formulas.create', compact('materials'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'code' => 'required|string|unique:formulas,code',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.material_id' => 'required|exists:materials,id',
            'items.*.quantity' => 'required|numeric|min:0.0001',
            'items.*.unit' => 'required|string',
        ]);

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

        activity()->causedBy(auth()->user())->performedOn($formula)->log("Formula '{$formula->name}' dibuat");
        return redirect()->route('super-admin.formulas.index')->with('success', 'Formula berhasil dibuat.');
    }

    public function show(Formula $formula)
    {
        $formula->load(['items.material', 'creator', 'approver']);
        return view('super-admin.formulas.show', compact('formula'));
    }

    public function edit(Formula $formula)
    {
        $materials = Material::where('status', 'active')->get();
        $formula->load('items.material');
        return view('super-admin.formulas.edit', compact('formula', 'materials'));
    }

    public function update(Request $request, Formula $formula)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'items' => 'required|array|min:1',
            'items.*.material_id' => 'required|exists:materials,id',
            'items.*.quantity' => 'required|numeric|min:0.0001',
        ]);
        $formula->update($request->only(['name', 'description']));
        $formula->items()->delete();
        foreach ($request->items as $item) {
            $formula->items()->create($item);
        }
        return redirect()->route('super-admin.formulas.index')->with('success', 'Formula berhasil diperbarui.');
    }

    public function destroy(Formula $formula)
    {
        $formula->delete();
        return redirect()->route('super-admin.formulas.index')->with('success', 'Formula berhasil dihapus.');
    }
}
