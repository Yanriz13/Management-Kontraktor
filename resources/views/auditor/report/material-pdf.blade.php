<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Laporan Aliran Material - Probis</title>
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

        /* === SECTIONS === */
        h2 { font-size: 10px; font-weight: bold; color: #0f172a; padding: 5px 0 5px 8px; margin-bottom: 8px; margin-top: 15px; border-left: 3px solid #0f172a; text-transform: uppercase; }
        h2.keluar { border-left-color: #ea580c; color: #ea580c; }

        /* === TABLES === */
        table.data-table { width: 100%; border-collapse: collapse; margin-top: 5px; margin-bottom: 20px; }
        table.data-table th { background: #0f172a; color: #fff; padding: 8px 10px; font-size: 8px; font-weight: bold; text-align: left; text-transform: uppercase; border: 1px solid #0f172a; }
        table.data-table.keluar th { background: #ea580c; border-color: #ea580c; }
        table.data-table td { padding: 7px 10px; font-size: 8.5px; color: #334155; border: 1px solid #cbd5e1; vertical-align: top; }
        table.data-table tbody tr:nth-child(even) { background: #f8fafc; }
        
        td.mono { font-family: 'Courier New', Courier, monospace; font-size: 8px; font-weight: bold; color: #0f172a; }
        td.right { text-align: right; font-weight: bold; color: #0f172a; }
        span.material-name { font-weight: bold; color: #334155; font-size: 8.5px; }
        span.material-code { font-family: 'Courier New', Courier, monospace; font-size: 7.5px; color: #64748b; }
        .empty-row td { text-align: center; color: #94a3b8; font-style: italic; padding: 16px; }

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
                <h1 class="doc-title">Laporan Rekapitulasi Aliran Material</h1>
                <p class="doc-subtitle">Daftar Penerimaan Masuk & Pengeluaran Keluar Logistik Gudang</p>
            </td>
            <td class="doc-meta-td">
                <table class="inner-meta-table">
                    <tr>
                        <td class="meta-label">Periode</td>
                        <td class="meta-val">: {{ $request->date_from ? \Carbon\Carbon::parse($request->date_from)->format('d/m/Y') : 'Awal' }} s/d {{ $request->date_to ? \Carbon\Carbon::parse($request->date_to)->format('d/m/Y') : 'Sekarang' }}</td>
                    </tr>
                    <tr>
                        <td class="meta-label">Tgl. Cetak</td>
                        <td class="meta-val">: {{ now()->format('d/m/Y H:i') }}</td>
                    </tr>
                    <tr>
                        <td class="meta-label">Status</td>
                        <td class="meta-val">: <strong style="color: #16a34a;">TERKONFIRMASI</strong></td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    {{-- === SECTION 1: PENERIMAAN MATERIAL (MASUK) === --}}
    <h2>1. Rekap Penerimaan Material (Masuk)</h2>
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 20%;">No. Dokumen</th>
                <th style="width: 15%;">Tgl. Masuk</th>
                <th style="width: 25%;">Vendor / Supplier</th>
                <th style="width: 25%;">Detail Material</th>
                <th style="width: 15%; text-align: right;">Kuantitas</th>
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
                    <td style="font-weight: bold;">{{ $rec->vendor->name }}</td>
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

    {{-- === SECTION 2: PENGELUARAN MATERIAL (KELUAR) === --}}
    <h2 class="keluar">2. Rekap Pengeluaran Material (Keluar)</h2>
    <table class="data-table keluar">
        <thead>
            <tr>
                <th style="width: 20%;">No. Dokumen</th>
                <th style="width: 15%;">Tgl. Keluar</th>
                <th style="width: 25%;">Tujuan / Catatan</th>
                <th style="width: 25%;">Detail Material</th>
                <th style="width: 15%; text-align: right;">Kuantitas</th>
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

    <!-- SIGNATURE AREA -->
    <table class="sig-table">
        <tr>
            <td class="sig-col" style="width: 50%;">
                <div class="sig-label">Dilaporkan Oleh,</div>
                <div class="sig-space"></div>
                <div class="sig-name">{{ auth()->user()->name ?? 'Auditor Internal' }}</div>
                <div class="sig-title">Staff Logistik / Auditor</div>
            </td>
            <td class="sig-col" style="width: 50%;">
                <div class="sig-label">Disetujui &amp; Diketahui Oleh,</div>
                <div class="sig-space"></div>
                <div class="sig-name">_____________________</div>
                <div class="sig-title">Manajer Gudang &amp; Logistik</div>
            </td>
        </tr>
    </table>

    <!-- FOOTER -->
    <div class="footer">
        <div class="footer-left">Laporan Aliran Material otomatis dari Probis CMS. Harap lampirkan lampiran dokumen terkait untuk verifikasi fisik.</div>
        <div class="footer-right">Dicetak: {{ now()->format('d M Y') }}</div>
    </div>
</body>
</html>
