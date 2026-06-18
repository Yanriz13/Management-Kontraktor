<?php

namespace App\Http\Controllers\Auditor;

use App\Http\Controllers\Controller;
use Spatie\Activitylog\Models\Activity;
use App\Models\ProjectAudit;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalAudits = ProjectAudit::count();
        
        // Document Completeness Rate: audits where all 4 admin docs are checked
        $completeDocsCount = ProjectAudit::where('doc_legalitas', true)
            ->where('doc_rab', true)
            ->where('doc_time_schedule', true)
            ->where('doc_kontrak', true)
            ->count();
        $docCompletenessRate = $totalAudits > 0 ? round(($completeDocsCount / $totalAudits) * 100, 1) : 100;

        // Financial Metrics
        $avgPhysicalProgress = $totalAudits > 0 ? round(ProjectAudit::avg('financial_progress_physical'), 1) : 0;
        $totalCostOverrun = ProjectAudit::sum('financial_cost_overrun');
        
        // Safety Compliance Rate: average compliance check of the 3 safety metrics
        $k3CompliantCount = ProjectAudit::where('k3_compliance', true)
            ->where('k3_ppe_used', true)
            ->where('k3_risk_mitigated', true)
            ->count();
        $k3ComplianceRate = $totalAudits > 0 ? round(($k3CompliantCount / $totalAudits) * 100, 1) : 100;

        $stats = [
            'total_audits' => $totalAudits,
            'doc_completeness_rate' => $docCompletenessRate,
            'avg_physical_progress' => $avgPhysicalProgress,
            'total_cost_overrun' => $totalCostOverrun,
            'k3_compliance_rate' => $k3ComplianceRate,
            'total_activities' => Activity::count(),
            'today_activities' => Activity::whereDate('created_at', today())->count(),
        ];

        $recentAudits = ProjectAudit::with(['assemblyWorkOrder', 'auditor'])->latest()->limit(5)->get();
        $recentActivities = Activity::with('causer')->latest()->limit(5)->get();

        return view('auditor.dashboard', compact('stats', 'recentAudits', 'recentActivities'));
    }
}
