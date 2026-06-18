<?php

namespace App\Http\Controllers\Operator;

use App\Http\Controllers\Controller;
use App\Models\AssemblyReturn;
use App\Models\AssemblyWorkOrder;
use App\Models\Location;
use App\Models\Material;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReturnMaterialController extends Controller
{
    public function index(Request $request)
    {
        $returns = AssemblyReturn::with(['workOrder', 'creator'])
            ->where('created_by', auth()->id())->latest()->paginate(3);
        return view('operator.return-material.index', compact('returns'));
    }

    public function create()
    {
        $workOrders = AssemblyWorkOrder::whereIn('status', ['in_progress', 'completed'])
            ->where(function ($q) {
                $q->where('operator_id', auth()->id())->orWhere('created_by', auth()->id());
            })->get();
        $locations = Location::where('status', 'active')->get();
        $materials = Material::where('status', 'active')->get();
        $docNumber = 'RTN-' . date('Ymd') . '-' . str_pad(AssemblyReturn::whereDate('created_at', today())->count() + 1, 4, '0', STR_PAD_LEFT);
        return view('operator.return-material.create', compact('workOrders', 'locations', 'materials', 'docNumber'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'document_number' => 'required|unique:assembly_returns,document_number',
            'assembly_work_order_id' => 'required|exists:assembly_work_orders,id',
            'return_date' => 'required|date',
            'reason' => 'required|string',
            'items' => 'required|array|min:1',
            'items.*.material_id' => 'required|exists:materials,id',
            'items.*.location_id' => 'required|exists:locations,id',
            'items.*.quantity' => 'required|numeric|min:0.0001',
        ]);

        DB::transaction(function () use ($request) {
            $return = AssemblyReturn::create([
                ...$request->only(['document_number', 'assembly_work_order_id', 'return_date', 'reason']),
                'status' => 'draft',
                'created_by' => auth()->id(),
            ]);
            foreach ($request->items as $item) {
                $return->items()->create($item);
            }
            activity()->causedBy(auth()->user())->performedOn($return)->log("Return '{$return->document_number}' dibuat");
        });

        return redirect()->route('operator.return-material.index')->with('success', 'Return material berhasil diajukan.');
    }
}
