<?php

namespace App\Http\Controllers\Auditor;

use App\Http\Controllers\Controller;
use App\Models\ProjectAudit;
use App\Models\AssemblyWorkOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Barryvdh\DomPDF\Facade\Pdf;

class ProjectAuditController extends Controller
{
    public function index(Request $request)
    {
        $query = ProjectAudit::with(['assemblyWorkOrder', 'auditor']);

        if ($request->filled('search')) {
            $query->where('audit_number', 'like', "%{$request->search}%")
                  ->orWhereHas('assemblyWorkOrder', function ($q) use ($request) {
                      $q->where('document_number', 'like', "%{$request->search}%");
                  });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $audits = $query->latest()->paginate(3)->withQueryString();

        return view('auditor.project-audit.index', compact('audits'));
    }

    public function create()
    {
        $workOrders = AssemblyWorkOrder::latest()->get();
        return view('auditor.project-audit.create', compact('workOrders'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'assembly_work_order_id' => 'nullable|exists:assembly_work_orders,id',
            'audit_date' => 'required|date',
            'status' => 'required|in:draft,completed',
            
            // Validation for checks
            'doc_legalitas' => 'boolean',
            'doc_rab' => 'boolean',
            'doc_time_schedule' => 'boolean',
            'doc_kontrak' => 'boolean',
            'notes_admin' => 'nullable|string',

            'financial_progress_physical' => 'numeric|min:0|max:100',
            'financial_billing_invoice' => 'numeric|min:0',
            'financial_markup_check' => 'boolean',
            'financial_cost_overrun' => 'numeric|min:0',
            'notes_financial' => 'nullable|string',

            'qc_progress_target' => 'numeric|min:0|max:100',
            'qc_progress_actual' => 'numeric|min:0|max:100',
            'qc_material_quality' => 'required|in:good,fair,poor',
            'qc_spec_conformity' => 'boolean',
            'notes_quality' => 'nullable|string',

            'k3_compliance' => 'boolean',
            'k3_ppe_used' => 'boolean',
            'k3_risk_mitigated' => 'boolean',
            'notes_k3' => 'nullable|string',

            'resource_worker_count' => 'integer|min:0',
            'resource_heavy_equipment' => 'nullable|string|max:255',
            'resource_duration_days' => 'integer|min:0',
            'notes_resources' => 'nullable|string',

            'general_recommendation' => 'nullable|string',
        ]);

        $data = $request->all();
        $data['auditor_id'] = auth()->id();
        
        // Handle checklist booleans explicitly since checkbox fields are omitted if unchecked
        $booleans = [
            'doc_legalitas', 'doc_rab', 'doc_time_schedule', 'doc_kontrak',
            'financial_markup_check', 'qc_spec_conformity',
            'k3_compliance', 'k3_ppe_used', 'k3_risk_mitigated'
        ];
        foreach ($booleans as $bool) {
            $data[$bool] = $request->has($bool) ? true : false;
        }

        // Generate unique audit number
        $data['audit_number'] = 'AUD-' . date('Ymd') . '-' . strtoupper(Str::random(4));

        ProjectAudit::create($data);

        return redirect()->route('auditor.project-audit.index')
            ->with('success', 'Audit kontraktor proyek berhasil ditambahkan!');
    }

    public function show(ProjectAudit $projectAudit)
    {
        $projectAudit->load(['assemblyWorkOrder.bom', 'auditor']);
        return view('auditor.project-audit.show', compact('projectAudit'));
    }

    public function downloadPdf(ProjectAudit $projectAudit)
    {
        $projectAudit->load(['assemblyWorkOrder.bom', 'auditor']);

        $pdf = Pdf::loadView('auditor.project-audit.show-pdf', compact('projectAudit'))
            ->setPaper('a4', 'portrait');

        return $pdf->download('Laporan-Audit-' . $projectAudit->audit_number . '.pdf');
    }

    public function edit(ProjectAudit $projectAudit)
    {
        $workOrders = AssemblyWorkOrder::latest()->get();
        return view('auditor.project-audit.edit', compact('projectAudit', 'workOrders'));
    }

    public function update(Request $request, ProjectAudit $projectAudit)
    {
        $request->validate([
            'assembly_work_order_id' => 'nullable|exists:assembly_work_orders,id',
            'audit_date' => 'required|date',
            'status' => 'required|in:draft,completed',
            
            // Validation for checks
            'doc_legalitas' => 'boolean',
            'doc_rab' => 'boolean',
            'doc_time_schedule' => 'boolean',
            'doc_kontrak' => 'boolean',
            'notes_admin' => 'nullable|string',

            'financial_progress_physical' => 'numeric|min:0|max:100',
            'financial_billing_invoice' => 'numeric|min:0',
            'financial_markup_check' => 'boolean',
            'financial_cost_overrun' => 'numeric|min:0',
            'notes_financial' => 'nullable|string',

            'qc_progress_target' => 'numeric|min:0|max:100',
            'qc_progress_actual' => 'numeric|min:0|max:100',
            'qc_material_quality' => 'required|in:good,fair,poor',
            'qc_spec_conformity' => 'boolean',
            'notes_quality' => 'nullable|string',

            'k3_compliance' => 'boolean',
            'k3_ppe_used' => 'boolean',
            'k3_risk_mitigated' => 'boolean',
            'notes_k3' => 'nullable|string',

            'resource_worker_count' => 'integer|min:0',
            'resource_heavy_equipment' => 'nullable|string|max:255',
            'resource_duration_days' => 'integer|min:0',
            'notes_resources' => 'nullable|string',

            'general_recommendation' => 'nullable|string',
        ]);

        $data = $request->all();
        
        // Handle checklist booleans explicitly
        $booleans = [
            'doc_legalitas', 'doc_rab', 'doc_time_schedule', 'doc_kontrak',
            'financial_markup_check', 'qc_spec_conformity',
            'k3_compliance', 'k3_ppe_used', 'k3_risk_mitigated'
        ];
        foreach ($booleans as $bool) {
            $data[$bool] = $request->has($bool) ? true : false;
        }

        $projectAudit->update($data);

        return redirect()->route('auditor.project-audit.index')
            ->with('success', 'Audit kontraktor proyek berhasil diperbarui!');
    }

    public function destroy(ProjectAudit $projectAudit)
    {
        $projectAudit->delete();
        return redirect()->route('auditor.project-audit.index')
            ->with('success', 'Audit kontraktor proyek berhasil dihapus!');
    }
}
