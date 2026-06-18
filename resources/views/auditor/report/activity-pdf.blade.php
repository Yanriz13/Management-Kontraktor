<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Laporan Aktivitas Log</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'DejaVu Sans', Arial, sans-serif; font-size: 10px; color: #1f2937; background: #fff; }
        .page-header { text-align: center; border-bottom: 2px solid #4f46e5; padding-bottom: 12px; margin-bottom: 18px; }
        .page-header .company { font-size: 13px; font-weight: bold; color: #1e1b4b; text-transform: uppercase; letter-spacing: 1px; }
        .page-header .report-title { font-size: 11px; font-weight: bold; color: #4f46e5; margin-top: 3px; text-transform: uppercase; }
        .page-header .report-sub { font-size: 9px; color: #6b7280; margin-top: 3px; }
        .meta-box { background: #f9fafb; border: 1px solid #e5e7eb; border-radius: 6px; padding: 8px 12px; margin-bottom: 14px; display: table; width: 100%; }
        .meta-item { display: table-cell; font-size: 9px; color: #374151; }
        .meta-item strong { color: #111827; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 10px; }
        thead tr { background: #4f46e5; color: #fff; }
        thead th { padding: 7px 8px; font-size: 8.5px; font-weight: bold; text-align: left; text-transform: uppercase; letter-spacing: 0.5px; }
        tbody tr:nth-child(even) { background: #f8f9ff; }
        tbody tr:nth-child(odd) { background: #ffffff; }
        tbody td { padding: 6px 8px; font-size: 9px; color: #374151; border-bottom: 1px solid #e5e7eb; vertical-align: top; }
        td.mono { font-family: 'Courier New', monospace; font-size: 8.5px; }
        td.bold { font-weight: bold; color: #111827; }
        td.role { font-size: 8px; color: #9ca3af; display: block; font-style: italic; }
        .empty-row td { text-align: center; color: #9ca3af; font-style: italic; padding: 20px; }
        .footer { margin-top: 20px; border-top: 1px solid #e5e7eb; padding-top: 10px; font-size: 8px; color: #9ca3af; display: table; width: 100%; }
        .footer-left { display: table-cell; }
        .footer-right { display: table-cell; text-align: right; }
        .total-badge { background: #ede9fe; color: #4f46e5; font-size: 9px; font-weight: bold; padding: 4px 10px; border-radius: 4px; border: 1px solid #c4b5fd; display: inline-block; margin-bottom: 10px; }
    </style>
</head>
<body>
    <div class="page-header">
        <div class="company">Probis — Sistem Manajemen Kontraktor</div>
        <div class="report-title">Laporan Aktivitas Log Sistem</div>
        <div class="report-sub">
            Periode: {{ \Carbon\Carbon::parse($request->date_from)->format('d/m/Y') }} s/d {{ \Carbon\Carbon::parse($request->date_to)->format('d/m/Y') }}
            &nbsp;|&nbsp; Dicetak: {{ now()->format('d/m/Y H:i') }}
        </div>
    </div>

    <div class="total-badge">Total Record: {{ $activities->count() }}</div>

    <table>
        <thead>
            <tr>
                <th style="width:5%">#</th>
                <th style="width:18%">Timestamp</th>
                <th style="width:20%">Pengguna</th>
                <th style="width:32%">Deskripsi Tindakan</th>
                <th style="width:15%">Model Terkait</th>
                <th style="width:10%">ID</th>
            </tr>
        </thead>
        <tbody>
            @forelse($activities as $i => $act)
            <tr>
                <td class="mono" style="color:#9ca3af;">{{ $i + 1 }}</td>
                <td class="mono">{{ $act->created_at->format('Y-m-d H:i:s') }}</td>
                <td class="bold">
                    {{ $act->causer->name ?? 'System Action' }}
                    @if($act->causer)
                    <span class="role">({{ $act->causer->getRoleNames()->first() }})</span>
                    @endif
                </td>
                <td>{{ $act->description }}</td>
                <td class="mono">{{ class_basename($act->subject_type) ?? '-' }}</td>
                <td class="mono bold">{{ $act->subject_id ?? '-' }}</td>
            </tr>
            @empty
            <tr class="empty-row"><td colspan="6">Tidak ada log aktivitas dalam rentang tanggal tersebut.</td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        <div class="footer-left">Laporan ini digenerate secara otomatis oleh Probis CMS</div>
        <div class="footer-right">Halaman 1 &mdash; {{ now()->format('d M Y') }}</div>
    </div>
</body>
</html>
