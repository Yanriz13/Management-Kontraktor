<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Laporan Aktivitas Log Sistem - Probis</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        @page { margin: 1.5cm; }
        body { font-family: 'Helvetica', 'Arial', sans-serif; font-size: 9px; color: #334155; background: #fff; line-height: 1.4; }
        
        /* === KOP SURAT FORMAL === */
        .kop-table { width: 100%; border-collapse: collapse; border: none; margin-bottom: 5px; }
        .kop-table td { border: none; padding: 0; }
        .kop-logo-td { width: 15%; vertical-align: middle; }
        .kop-logo-placeholder { 
            background: #0f172a; 
            color: #fff; 
            font-size: 15px; 
            font-weight: bold; 
            text-align: center; 
            padding: 12px 6px; 
            border-radius: 6px; 
            letter-spacing: 1px;
        }
        .kop-info-td { width: 85%; padding-left: 20px; vertical-align: middle; text-align: left; }
        .kop-company-name { font-size: 16px; font-weight: bold; color: #0f172a; letter-spacing: 0.5px; }
        .kop-company-sub { font-size: 9px; color: #f97316; font-weight: bold; margin-top: 1px; text-transform: uppercase; }
        .kop-company-contact { font-size: 8px; color: #64748b; margin-top: 3px; }
        .kop-divider { border-bottom: 2.5px solid #0f172a; border-top: 1px solid #f97316; height: 3px; margin-top: 6px; margin-bottom: 15px; }
        
        /* === DOCUMENT HEADER === */
        .title-meta-table { width: 100%; border-collapse: collapse; margin-bottom: 15px; }
        .title-meta-table td { border: none; padding: 0; }
        .doc-title-td { width: 60%; vertical-align: middle; }
        .doc-title { font-size: 13px; font-weight: bold; color: #0f172a; text-transform: uppercase; }
        .doc-subtitle { font-size: 9px; color: #64748b; margin-top: 2px; }
        .doc-meta-td { width: 40%; vertical-align: middle; }
        .inner-meta-table { width: 100%; border-collapse: collapse; }
        .inner-meta-table td { padding: 2px 4px; font-size: 8.5px; border: none; }
        .meta-label { font-weight: bold; color: #475569; width: 35%; text-align: left; }
        .meta-val { color: #0f172a; width: 65%; }

        /* === TABLES === */
        table.data-table { width: 100%; border-collapse: collapse; margin-top: 5px; margin-bottom: 20px; }
        table.data-table th { background: #0f172a; color: #fff; padding: 8px 10px; font-size: 8px; font-weight: bold; text-align: left; text-transform: uppercase; border: 1px solid #0f172a; }
        table.data-table td { padding: 7px 10px; font-size: 8.5px; color: #334155; border: 1px solid #cbd5e1; vertical-align: top; }
        table.data-table tbody tr:nth-child(even) { background: #f8fafc; }
        
        td.mono { font-family: 'Courier New', Courier, monospace; font-size: 8px; }
        td.bold { font-weight: bold; color: #0f172a; }
        span.role { font-size: 7.5px; color: #64748b; display: block; font-style: italic; font-weight: normal; margin-top: 2px; }
        .empty-row td { text-align: center; color: #94a3b8; font-style: italic; padding: 20px; }
        
        /* === SIGNATURES === */
        .sig-table { width: 100%; border-collapse: collapse; margin-top: 30px; page-break-inside: avoid; }
        .sig-table td { border: none; padding: 0; }
        .sig-col { text-align: center; }
        .sig-label { font-size: 9px; color: #475569; margin-bottom: 50px; }
        .sig-space { height: 50px; }
        .sig-name { font-size: 9px; font-weight: bold; color: #0f172a; text-decoration: underline; }
        .sig-title { font-size: 8px; color: #64748b; margin-top: 2px; }

        /* === FOOTER === */
        .footer { margin-top: 20px; border-top: 1px solid #e2e8f0; padding-top: 10px; font-size: 7.5px; color: #94a3b8; display: table; width: 100%; }
        .footer-left { display: table-cell; }
        .footer-right { display: table-cell; text-align: right; }
    </style>
</head>
<body>
    <!-- KOP SURAT FORMAL -->
    <table class="kop-table">
        <tr>
            <td class="kop-logo-td">
                <div class="kop-logo-placeholder">PROBIS</div>
            </td>
            <td class="kop-info-td">
                <div class="kop-company-name">PROBIS CONTRACTOR SYSTEM</div>
                <div class="kop-company-sub">Sistem Manajemen Kontraktor Modular & Lisensi</div>
                <div class="kop-company-contact">Jl. Letjen S. Parman No. 28, Jakarta Barat | Telp: (021) 5678901 | Email: support@probis.co.id</div>
            </td>
        </tr>
    </table>
    <div class="kop-divider"></div>

    <!-- DOCUMENT TITLE AND META -->
    <table class="title-meta-table">
        <tr>
            <td class="doc-title-td">
                <h1 class="doc-title">Laporan Aktivitas Log Sistem</h1>
                <p class="doc-subtitle">Rekam Jejak Tindakan & Modifikasi Data Pengguna</p>
            </td>
            <td class="doc-meta-td">
                <table class="inner-meta-table">
                    <tr>
                        <td class="meta-label">Periode</td>
                        <td class="meta-val">: {{ \Carbon\Carbon::parse($request->date_from)->format('d/m/Y') }} s/d {{ \Carbon\Carbon::parse($request->date_to)->format('d/m/Y') }}</td>
                    </tr>
                    <tr>
                        <td class="meta-label">Tgl. Cetak</td>
                        <td class="meta-val">: {{ now()->format('d/m/Y H:i') }}</td>
                    </tr>
                    <tr>
                        <td class="meta-label">Total Record</td>
                        <td class="meta-val">: <strong>{{ $activities->count() }} log</strong></td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    <!-- DATA TABLE -->
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 5%;">#</th>
                <th style="width: 17%;">Timestamp</th>
                <th style="width: 20%;">Pengguna (Causer)</th>
                <th style="width: 35%;">Deskripsi Tindakan</th>
                <th style="width: 15%;">Model Terkait</th>
                <th style="width: 8%;">ID</th>
            </tr>
        </thead>
        <tbody>
            @forelse($activities as $i => $act)
            <tr>
                <td class="mono" style="color: #94a3b8;">{{ $i + 1 }}</td>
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

    <!-- SIGNATURE AREA -->
    <table class="sig-table">
        <tr>
            <td class="sig-col" style="width: 50%;">
                <div class="sig-label">Disiapkan Oleh,</div>
                <div class="sig-space"></div>
                <div class="sig-name">{{ auth()->user()->name ?? 'Auditor Internal' }}</div>
                <div class="sig-title">Staff Auditor CMS</div>
            </td>
            <td class="sig-col" style="width: 50%;">
                <div class="sig-label">Disetujui &amp; Diketahui Oleh,</div>
                <div class="sig-space"></div>
                <div class="sig-name">_____________________</div>
                <div class="sig-title">Kepala Divisi Audit / Manajemen</div>
            </td>
        </tr>
    </table>

    <!-- FOOTER -->
    <div class="footer">
        <div class="footer-left">Laporan ini dibuat otomatis melalui Probis Contractor Management System. Dokumen ini sah dan bersifat rahasia.</div>
        <div class="footer-right">Tanggal Cetak: {{ now()->format('d M Y') }}</div>
    </div>
</body>
</html>
