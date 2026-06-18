<?php

namespace App\Http\Controllers\Operator;

use App\Http\Controllers\Controller;
use App\Models\AssemblyWorkOrder;
use Illuminate\Http\Request;

class ScanQrController extends Controller
{
    public function index()
    {
        $dummyQrs = \App\Models\AssemblyWorkOrder::latest()->take(5)->get(['document_number', 'qr_code', 'status']);
        return view('operator.scan-qr.index', compact('dummyQrs'));
    }

    public function scan(Request $request)
    {
        $request->validate([
            'qr_code' => 'required|string',
        ]);

        $awo = AssemblyWorkOrder::with(['bom', 'items.material', 'items.location'])
            ->where('qr_code', $request->qr_code)
            ->first();

        if (!$awo) {
            return response()->json(['success' => false, 'message' => 'QR Code tidak ditemukan.'], 404);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'id' => $awo->id,
                'document_number' => $awo->document_number,
                'bom_name' => $awo->bom->name,
                'planned_quantity' => $awo->planned_quantity,
                'status' => $awo->status,
                'planned_date' => $awo->planned_date->format('d/m/Y'),
                'url' => route('operator.assembly.show', $awo),
            ]
        ]);
    }
}
