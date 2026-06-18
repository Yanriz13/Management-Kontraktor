<?php

namespace App\Http\Controllers\Auditor;

use App\Http\Controllers\Controller;
use App\Models\AssemblyWorkOrder;
use App\Models\Material;
use App\Models\MaterialReceipt;
use App\Models\MaterialIssue;
use Illuminate\Http\Request;
use Spatie\Activitylog\Models\Activity;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    public function index()
    {
        return view('auditor.report.index');
    }

    public function activityReport(Request $request)
    {
        $request->validate([
            'date_from' => 'required|date',
            'date_to' => 'required|date|after_or_equal:date_from',
        ]);

        $activities = Activity::with('causer')
            ->whereBetween('created_at', [$request->date_from, $request->date_to . ' 23:59:59'])
            ->latest()->get();

        return view('auditor.report.activity', compact('activities', 'request'));
    }

    public function activityReportPdf(Request $request)
    {
        $request->validate([
            'date_from' => 'required|date',
            'date_to'   => 'required|date|after_or_equal:date_from',
        ]);

        $activities = Activity::with('causer')
            ->whereBetween('created_at', [$request->date_from, $request->date_to . ' 23:59:59'])
            ->latest()->get();

        $pdf = Pdf::loadView('auditor.report.activity-pdf', compact('activities', 'request'))
            ->setPaper('a4', 'landscape');

        $filename = 'Laporan-Log-Aktivitas-' . $request->date_from . '-' . $request->date_to . '.pdf';
        return $pdf->download($filename);
    }

    public function materialReport(Request $request)
    {
        $receipts = MaterialReceipt::with(['vendor', 'items.material'])
            ->where('status', 'confirmed')
            ->when($request->date_from, fn($q) => $q->whereDate('receipt_date', '>=', $request->date_from))
            ->when($request->date_to, fn($q) => $q->whereDate('receipt_date', '<=', $request->date_to))
            ->get();

        $issues = MaterialIssue::with(['items.material'])
            ->where('status', 'confirmed')
            ->when($request->date_from, fn($q) => $q->whereDate('issue_date', '>=', $request->date_from))
            ->when($request->date_to, fn($q) => $q->whereDate('issue_date', '<=', $request->date_to))
            ->get();

        return view('auditor.report.material', compact('receipts', 'issues', 'request'));
    }

    public function materialReportPdf(Request $request)
    {
        $receipts = MaterialReceipt::with(['vendor', 'items.material'])
            ->where('status', 'confirmed')
            ->when($request->date_from, fn($q) => $q->whereDate('receipt_date', '>=', $request->date_from))
            ->when($request->date_to, fn($q) => $q->whereDate('receipt_date', '<=', $request->date_to))
            ->get();

        $issues = MaterialIssue::with(['items.material'])
            ->where('status', 'confirmed')
            ->when($request->date_from, fn($q) => $q->whereDate('issue_date', '>=', $request->date_from))
            ->when($request->date_to, fn($q) => $q->whereDate('issue_date', '<=', $request->date_to))
            ->get();

        $pdf = Pdf::loadView('auditor.report.material-pdf', compact('receipts', 'issues', 'request'))
            ->setPaper('a4', 'portrait');

        $from = $request->date_from ?? 'Awal';
        $to   = $request->date_to   ?? 'Sekarang';
        return $pdf->download("Laporan-Aliran-Material-{$from}-{$to}.pdf");
    }
}
