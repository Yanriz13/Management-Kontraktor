<?php

namespace App\Http\Controllers\Engineer;

use App\Http\Controllers\Controller;
use App\Models\Bom;
use App\Models\BomItem;
use App\Models\Material;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BomController extends Controller
{
    public function index(Request $request)
    {
        $query = Bom::with('creator');
        if ($request->filled('status')) $query->where('status', $request->status);
        if ($request->filled('search')) {
            $query->where('name', 'like', "%{$request->search}%")
                  ->orWhere('code', 'like', "%{$request->search}%");
        }
        $boms = $query->latest()->paginate(2)->withQueryString();
        return view('engineer.bom.index', compact('boms'));
    }

    public function create()
    {
        $materials = Material::where('status', 'active')->get();
        $code = 'BOM-' . date('Ym') . '-' . str_pad(Bom::whereYear('created_at', date('Y'))->whereMonth('created_at', date('m'))->count() + 1, 4, '0', STR_PAD_LEFT);
        return view('engineer.bom.create', compact('materials', 'code'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'code' => 'required|string|unique:boms,code',
            'name' => 'required|string|max:255',
            'product_name' => 'required|string|max:255',
            'product_unit' => 'required|string',
            'product_quantity' => 'required|numeric|min:0.0001',
            'version' => 'required|string',
            'items' => 'required|array|min:1',
            'items.*.material_id' => 'required|exists:materials,id',
            'items.*.quantity' => 'required|numeric|min:0.0001',
            'items.*.unit' => 'required|string',
        ]);

        DB::transaction(function () use ($request) {
            $bom = Bom::create([
                ...$request->only(['code', 'name', 'product_name', 'product_unit', 'product_quantity', 'version', 'description']),
                'status' => 'draft',
                'created_by' => auth()->id(),
            ]);
            foreach ($request->items as $item) {
                $bom->items()->create($item);
            }
            activity()->causedBy(auth()->user())->performedOn($bom)->log("BOM '{$bom->name}' dibuat");
        });

        return redirect()->route('engineer.bom.index')->with('success', 'BOM berhasil dibuat.');
    }

    public function show(Bom $bom)
    {
        $bom->load(['items.material', 'creator', 'approver', 'assemblyWorkOrders']);
        return view('engineer.bom.show', compact('bom'));
    }

    public function edit(Bom $bom)
    {
        if ($bom->status === 'active') {
            return back()->with('error', 'BOM yang sudah aktif tidak dapat diedit.');
        }
        $materials = Material::where('status', 'active')->get();
        $bom->load('items.material');
        return view('engineer.bom.edit', compact('bom', 'materials'));
    }

    public function update(Request $request, Bom $bom)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'product_name' => 'required|string',
            'items' => 'required|array|min:1',
            'items.*.material_id' => 'required|exists:materials,id',
            'items.*.quantity' => 'required|numeric|min:0.0001',
        ]);

        DB::transaction(function () use ($request, $bom) {
            $bom->update($request->only(['name', 'product_name', 'product_unit', 'product_quantity', 'description', 'version']));
            $bom->items()->delete();
            foreach ($request->items as $item) {
                $bom->items()->create($item);
            }
            activity()->causedBy(auth()->user())->performedOn($bom)->log("BOM '{$bom->name}' diupdate");
        });

        return redirect()->route('engineer.bom.index')->with('success', 'BOM berhasil diperbarui.');
    }

    public function destroy(Bom $bom)
    {
        if ($bom->status === 'active') {
            return back()->with('error', 'BOM yang sudah aktif tidak dapat dihapus.');
        }
        $bom->delete();
        return redirect()->route('engineer.bom.index')->with('success', 'BOM berhasil dihapus.');
    }
}
