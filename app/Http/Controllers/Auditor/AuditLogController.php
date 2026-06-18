<?php

namespace App\Http\Controllers\Auditor;

use App\Http\Controllers\Controller;
use Spatie\Activitylog\Models\Activity;
use Illuminate\Http\Request;

class AuditLogController extends Controller
{
    public function index(Request $request)
    {
        $query = Activity::with('causer');
        if ($request->filled('causer_id')) {
            $query->where('causer_id', $request->causer_id);
        }
        if ($request->filled('subject_type')) {
            $query->where('subject_type', 'like', "%{$request->subject_type}%");
        }
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }
        if ($request->filled('search')) {
            $query->where('description', 'like', "%{$request->search}%");
        }
        $activities = $query->latest()->paginate(3)->withQueryString();
        return view('auditor.audit-log.index', compact('activities'));
    }

    public function show(Activity $activity)
    {
        $activity->load('causer');
        return view('auditor.audit-log.show', compact('activity'));
    }
}
