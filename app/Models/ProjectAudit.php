<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProjectAudit extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'audit_number',
        'assembly_work_order_id',
        'auditor_id',
        'audit_date',
        'status',
        
        // 1. Administrasi & Dokumen
        'doc_legalitas',
        'doc_rab',
        'doc_time_schedule',
        'doc_kontrak',
        'notes_admin',

        // 2. Keuangan & Penagihan
        'financial_progress_physical',
        'financial_billing_invoice',
        'financial_markup_check',
        'financial_cost_overrun',
        'notes_financial',

        // 3. Progres Fisik & Kualitas
        'qc_progress_target',
        'qc_progress_actual',
        'qc_material_quality',
        'qc_spec_conformity',
        'notes_quality',

        // 4. Keselamatan Kerja (K3)
        'k3_compliance',
        'k3_ppe_used',
        'k3_risk_mitigated',
        'notes_k3',

        // 5. Waktu & Sumber Daya
        'resource_worker_count',
        'resource_heavy_equipment',
        'resource_duration_days',
        'notes_resources',

        // Rekomendasi
        'general_recommendation',
    ];

    protected $casts = [
        'audit_date' => 'date',
        'doc_legalitas' => 'boolean',
        'doc_rab' => 'boolean',
        'doc_time_schedule' => 'boolean',
        'doc_kontrak' => 'boolean',
        'financial_markup_check' => 'boolean',
        'financial_progress_physical' => 'decimal:2',
        'financial_billing_invoice' => 'decimal:2',
        'financial_cost_overrun' => 'decimal:2',
        'qc_progress_target' => 'decimal:2',
        'qc_progress_actual' => 'decimal:2',
        'qc_spec_conformity' => 'boolean',
        'k3_compliance' => 'boolean',
        'k3_ppe_used' => 'boolean',
        'k3_risk_mitigated' => 'boolean',
        'resource_worker_count' => 'integer',
        'resource_duration_days' => 'integer',
    ];

    public function assemblyWorkOrder()
    {
        return $this->belongsTo(AssemblyWorkOrder::class);
    }

    public function auditor()
    {
        return $this->belongsTo(User::class, 'auditor_id');
    }
}
