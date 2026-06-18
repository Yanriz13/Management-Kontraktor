<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Laporan Aliran Material</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'DejaVu Sans', Arial, sans-serif; font-size: 10px; color: #1f2937; background: #fff; }
        .page-header { text-align: center; border-bottom: 2px solid #4f46e5; padding-bottom: 12px; margin-bottom: 18px; }
        .page-header .company { font-size: 13px; font-weight: bold; color: #1e1b4b; text-transform: uppercase; letter-spacing: 1px; }
        .page-header .report-title { font-size: 11px; font-weight: bold; color: #4f46e5; margin-top: 3px; text-transform: uppercase; }
        .page-header .report-sub { font-size: 9px; color: #6b7280; margin-top: 3px; }
        h2 { font-size: 10px; font-weight: bold; color: #111827; padding: 5px 0 5px 8px; margin-bottom: 6px; margin-top: 14px; border-left: 3px solid #4f46e5; }
        h2.keluar { border-left-color: #d97706; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 14px; }
        thead tr { background: #4f46e5; color: #fff; }
        thead tr.keluar { background: #d97706; }
        thead th { padding: 7px 8px; font-size: 8.5px; font-weight: bold; text-align: left; text-transform: uppercase; letter-spacing: 0.5px; }
        tbody tr:nth-child(even) { background: #f8f9ff; }
        tbody tr:nth-child(odd) { background: #ffffff; }
        tbody td { padding: 6px 8px; font-size: 9px; color: #374151; border-bottom: 1px solid #e5e7eb; vertical-align: top; }
        td.mono { font-family: 'Courier New', monospace; font-size: 8.5px; font-weight: bold; color: #111827; }
        td.right { text-align: right; font-weight: bold; color: #111827; }
        td.material-name { font-weight: bold; color: #1f2937; font-size: 9px; }
        td.material-code { font-family: 'Courier New', monospace; font-size: 8px; color: #9ca3af; }
        .empty-row td { text-align: center; color: #9ca3af; font-style: italic; padding: 14px; }
        .section-divider { height: 8px; }
        .footer { margin-top: 16px; border-top: 1px solid #e5e7eb; padding-top: 8px; font-size: 8px; color: #9ca3af; display: table; width: 100%; }
        .footer-left { display: table-cell; }
        .footer-right { display: table-cell; text-align: right; }
        .section-label { font-size: 8.5px; text-transform: uppercase; font-weight: bold; letter-spacing: 0.5px; }
    </style>
</head>
<body>
    <div class="page-header">
        <div class="company">Probis — Sistem Manajemen Kontraktor</div>
        <div class="report-title">Laporan Rekapitulasi Aliran Material</div>
        <div class="report-sub">
            Periode: {{ $request->date_from ? \Carbon\Carbon::parse($request->date_from)->format('d/m/Y') : 'Awal' }}
            s/d {{ $request->date_to ? \Carbon\Carbon::parse($request->date_to)->format('d/m/Y') : 'Sekarang' }}
            &nbsp;|&nbsp; Dicetak: {{ now()->format('d/m/Y H:i') }}
        </div>
    </div>

    {{-- === SECTION 1: PENERIMAAN MATERIAL (MASUK) === --}}
    <h2>1. Rekap Penerimaan Material (Masuk)</h2>
    <table>
        <thead>
            <tr>
                <th style="width:20%">No. Penerimaan</th>
                <th style="width:13%">Tgl. Masuk</th>
                <th style="width:22%">Vendor / Suplier</th>
                <th style="width:30%">Material</th>
                <th style="width:15%; text-align:right;">Kuantitas</th>
            </tr>
        </thead>
        <tbody>
            @php $hasReceipts = false; @endphp
            @foreach($receipts as $rec)
                @foreach($rec->items as $item)
                @php $hasReceipts = true; @endphp
                <tr>
                    <td class="mono">{{ $rec->document_number }}</td>
                    <td>{{ $rec->receipt_date->format('d/m/Y') }}</td>
                    <td style="font-weight:bold;">{{ $rec->vendor->name }}</td>
                    <td>
                        <span class="material-name">{{ $item->material->name }}</span><br>
                        <span class="material-code">{{ $item->material->code }}</span>
                    </td>
                    <td class="right">{{ number_format($item->quantity, 4) }} {{ $item->unit }}</td>
                </tr>
                @endforeach
            @endforeach
            @if(!$hasReceipts)
            <tr class="empty-row"><td colspan="5">Tidak ada penerimaan material terkonfirmasi dalam rentang tanggal.</td></tr>
            @endif
        </tbody>
    </table>

    <div class="section-divider"></div>

    {{-- === SECTION 2: PENGELUARAN MATERIAL (KELUAR) === --}}
    <h2 class="keluar">2. Rekap Pengeluaran Material (Keluar)</h2>
    <table>
        <thead>
            <tr class="keluar">
                <th style="width:20%">No. Pengeluaran</th>
                <th style="width:13%">Tgl. Keluar</th>
                <th style="width:22%">Tujuan / Deskripsi</th>
                <th style="width:30%">Material</th>
                <th style="width:15%; text-align:right;">Kuantitas</th>
            </tr>
        </thead>
        <tbody>
            @php $hasIssues = false; @endphp
            @foreach($issues as $iss)
                @foreach($iss->items as $item)
                @php $hasIssues = true; @endphp
                <tr>
                    <td class="mono">{{ $iss->document_number }}</td>
                    <td>{{ $iss->issue_date->format('d/m/Y') }}</td>
                    <td>{{ $iss->notes ?? 'Pengeluaran Perakitan Lapangan' }}</td>
                    <td>
                        <span class="material-name">{{ $item->material->name }}</span><br>
                        <span class="material-code">{{ $item->material->code }}</span>
                    </td>
                    <td class="right">{{ number_format($item->quantity, 4) }} {{ $item->unit }}</td>
                </tr>
                @endforeach
            @endforeach
            @if(!$hasIssues)
            <tr class="empty-row"><td colspan="5">Tidak ada pengeluaran material terkonfirmasi dalam rentang tanggal.</td></tr>
            @endif
        </tbody>
    </table>

    <div class="footer">
        <div class="footer-left">Laporan ini digenerate secara otomatis oleh Probis CMS</div>
        <div class="footer-right">{{ now()->format('d M Y') }}</div>
    </div>
</body>
</html>
