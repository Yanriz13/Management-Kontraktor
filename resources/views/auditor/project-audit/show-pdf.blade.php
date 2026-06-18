<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Laporan Audit - {{ $projectAudit->audit_number }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'DejaVu Sans', Arial, sans-serif; font-size: 10px; color: #1f2937; background: #fff; }

        /* === HEADER === */
        .page-header { border-bottom: 2px solid #4f46e5; padding-bottom: 12px; margin-bottom: 14px; display: table; width: 100%; }
        .header-left { display: table-cell; vertical-align: middle; }
        .header-right { display: table-cell; vertical-align: middle; text-align: right; }
        .company { font-size: 12px; font-weight: bold; color: #1e1b4b; text-transform: uppercase; letter-spacing: 0.5px; }
        .report-label { font-size: 8.5px; text-transform: uppercase; font-weight: bold; color: #4f46e5; letter-spacing: 1px; margin-top: 2px; }
        .audit-number { font-size: 15px; font-weight: bold; color: #111827; margin-top: 2px; }
        .status-badge { display: inline-block; padding: 3px 10px; border-radius: 20px; font-size: 8px; font-weight: bold; border: 1px solid; }
        .status-completed { background: #d1fae5; color: #065f46; border-color: #a7f3d0; }
        .status-draft { background: #fef3c7; color: #92400e; border-color: #fcd34d; }
        .date-info { font-size: 9px; color: #6b7280; margin-top: 4px; }

        /* === META GRID === */
        .meta-grid { background: #f9fafb; border: 1px solid #e5e7eb; border-radius: 6px; padding: 10px 12px; margin-bottom: 12px; display: table; width: 100%; }
        .meta-col { display: table-cell; vertical-align: top; width: 50%; padding-right: 8px; }
        .meta-label { font-size: 8px; text-transform: uppercase; letter-spacing: 0.5px; font-weight: bold; color: #6b7280; display: block; margin-bottom: 2px; }
        .meta-value { font-size: 10px; font-weight: bold; color: #111827; }
        .meta-sub { font-size: 8.5px; color: #6b7280; margin-top: 1px; }

        /* === SECTIONS === */
        .section { border-bottom: 1px solid #e5e7eb; padding-bottom: 10px; margin-bottom: 10px; }
        .section:last-child { border-bottom: none; }
        .section-header { display: table; width: 100%; margin-bottom: 8px; }
        .section-num { display: table-cell; vertical-align: middle; width: 22px; }
        .section-num span { display: inline-block; width: 18px; height: 18px; line-height: 18px; text-align: center; background: #ede9fe; color: #4f46e5; font-size: 9px; font-weight: bold; border-radius: 4px; }
        .section-title { display: table-cell; vertical-align: middle; font-size: 10px; font-weight: bold; color: #111827; }

        /* Checklist grid */
        .check-grid { display: table; width: 100%; margin-bottom: 8px; }
        .check-col { display: table-cell; padding: 2px 6px 2px 0; font-size: 9px; color: #374151; }
        .check-ok { color: #059669; font-weight: bold; }
        .check-fail { color: #dc2626; font-weight: bold; }

        /* Data rows */
        .data-row { display: table; width: 100%; margin-bottom: 6px; }
        .data-label { display: table-cell; width: 45%; font-size: 9px; color: #6b7280; }
        .data-value { display: table-cell; font-size: 10px; font-weight: bold; color: #111827; }
        .data-value.warning { color: #d97706; }
        .data-value.danger { color: #dc2626; }

        /* Badge inline */
        .badge { display: inline-block; padding: 2px 8px; border-radius: 4px; font-size: 8.5px; font-weight: bold; border: 1px solid; margin-bottom: 6px; }
        .badge-red { background: #fef2f2; color: #991b1b; border-color: #fecaca; }
        .badge-green { background: #f0fdf4; color: #166534; border-color: #bbf7d0; }
        .badge-amber { background: #fffbeb; color: #92400e; border-color: #fcd34d; }

        /* Notes box */
        .notes-box { background: #f9fafb; border: 1px solid #e5e7eb; border-left: 3px solid #4f46e5; border-radius: 0 4px 4px 0; padding: 6px 10px; font-size: 9px; color: #374151; line-height: 1.5; margin-top: 4px; }
        .notes-box strong { font-size: 8.5px; text-transform: uppercase; letter-spacing: 0.5px; color: #6b7280; display: block; margin-bottom: 2px; }

        /* Recommendation box */
        .recommendation-box { background: #eef2ff; border: 1px solid #c7d2fe; border-radius: 6px; padding: 10px 12px; margin-top: 10px; }
        .recommendation-box .rec-title { font-size: 10px; font-weight: bold; color: #312e81; margin-bottom: 5px; }
        .recommendation-box p { font-size: 9px; color: #3730a3; line-height: 1.6; }

        /* Signature */
        .signature-area { display: table; width: 100%; margin-top: 24px; border-top: 1px solid #e5e7eb; padding-top: 16px; }
        .sig-col { display: table-cell; width: 50%; text-align: center; padding: 0 12px; }
        .sig-label { font-size: 8.5px; color: #6b7280; margin-bottom: 40px; }
        .sig-name { font-size: 10px; font-weight: bold; color: #111827; border-top: 1px solid #9ca3af; display: inline-block; min-width: 140px; padding-top: 4px; }
        .sig-id { font-size: 8px; color: #9ca3af; margin-top: 2px; }

        /* Footer */
        .footer { margin-top: 14px; border-top: 1px solid #e5e7eb; padding-top: 6px; display: table; width: 100%; font-size: 8px; color: #9ca3af; }
        .footer-left { display: table-cell; }
        .footer-right { display: table-cell; text-align: right; }
    </style>
</head>
<body>

    {{-- === DOCUMENT HEADER === --}}
    <div class="page-header">
        <div class="header-left">
            <div class="company">Probis — Sistem Manajemen Kontraktor</div>
            <div class="report-label">Laporan Hasil Pemeriksaan Audit Kontraktor</div>
            <div class="audit-number">{{ $projectAudit->audit_number }}</div>
        </div>
        <div class="header-right">
            <span class="status-badge {{ $projectAudit->status === 'completed' ? 'status-completed' : 'status-draft' }}">
                {{ $projectAudit->status === 'completed' ? 'LAPORAN FINAL' : 'DRAFT AUDIT' }}
            </span>
            <div class="date-info">
                Tanggal Audit: <strong>{{ $projectAudit->audit_date->format('d F Y') }}</strong><br>
                Auditor: <strong>{{ $projectAudit->auditor->name ?? 'N/A' }}</strong><br>
                Dicetak: {{ now()->format('d/m/Y H:i') }}
            </div>
        </div>
    </div>

    {{-- === META REFERENCE === --}}
    <div class="meta-grid">
        <div class="meta-col">
            <span class="meta-label">Proyek Terkait / Work Order</span>
            @if($projectAudit->assemblyWorkOrder)
                <span class="meta-value">{{ $projectAudit->assemblyWorkOrder->document_number }}</span>
                <div class="meta-sub">BOM Unit: {{ $projectAudit->assemblyWorkOrder->bom->name ?? 'N/A' }}</div>
            @else
                <span class="meta-value" style="color:#9ca3af;font-style:italic;">Tanpa Acuan Work Order</span>
            @endif
        </div>
        <div class="meta-col">
            <span class="meta-label">Detail Progress Fisik</span>
            @if($projectAudit->assemblyWorkOrder)
                <span class="meta-value">{{ number_format($projectAudit->assemblyWorkOrder->actual_quantity, 2) }} / {{ number_format($projectAudit->assemblyWorkOrder->planned_quantity, 2) }} {{ $projectAudit->assemblyWorkOrder->bom->product_unit ?? '' }}</span>
                <div class="meta-sub">Aktual / Rencana</div>
            @else
                <span class="meta-value" style="color:#9ca3af;font-style:italic;">Tidak ada data terhubung</span>
            @endif
        </div>
    </div>

    {{-- === SECTION 1: Pemeriksaan Dokumen === --}}
    <div class="section">
        <div class="section-header">
            <div class="section-num"><span>1</span></div>
            <div class="section-title">Pemeriksaan Dokumen &amp; Administrasi</div>
        </div>
        <div class="check-grid">
            @php
                $docs = [
                    'Dokumen Legalitas' => $projectAudit->doc_legalitas,
                    'Rencana Anggaran Biaya (RAB)' => $projectAudit->doc_rab,
                    'Time Schedule / Kurva S' => $projectAudit->doc_time_schedule,
                    'Kontrak Kerja / SPK' => $projectAudit->doc_kontrak
                ];
            @endphp
            @foreach($docs as $label => $checked)
            <div class="check-col" style="width:25%">
                <span class="{{ $checked ? 'check-ok' : 'check-fail' }}">{{ $checked ? '&#10003;' : '&#10007;' }}</span>
                {{ $label }}
            </div>
            @endforeach
        </div>
        <div class="notes-box">
            <strong>Catatan Temuan Administrasi</strong>
            {{ $projectAudit->notes_admin ?? 'Tidak ada catatan.' }}
        </div>
    </div>

    {{-- === SECTION 2: Audit Keuangan === --}}
    <div class="section">
        <div class="section-header">
            <div class="section-num"><span>2</span></div>
            <div class="section-title">Audit Keuangan &amp; Penagihan</div>
        </div>
        <div class="data-row">
            <div class="data-label">Kemajuan Fisik yang Dicocokkan:</div>
            <div class="data-value">{{ $projectAudit->financial_progress_physical }}%</div>
        </div>
        <div class="data-row">
            <div class="data-label">Nominal Invoice / Termyn:</div>
            <div class="data-value">Rp {{ number_format($projectAudit->financial_billing_invoice, 0, ',', '.') }}</div>
        </div>
        <div class="data-row">
            <div class="data-label">Cost Overrun (Bengkak Biaya):</div>
            <div class="data-value {{ $projectAudit->financial_cost_overrun > 0 ? 'danger' : '' }}">Rp {{ number_format($projectAudit->financial_cost_overrun, 0, ',', '.') }}</div>
        </div>
        <span class="badge {{ $projectAudit->financial_markup_check ? 'badge-red' : 'badge-green' }}">
            {{ $projectAudit->financial_markup_check ? 'DITEMUKAN INDIKASI MARK-UP HARGA MATERIAL' : 'BEBAS INDIKASI MARK-UP / HARGA MATERIAL WAJAR' }}
        </span>
        <div class="notes-box">
            <strong>Catatan Temuan Keuangan</strong>
            {{ $projectAudit->notes_financial ?? 'Tidak ada catatan.' }}
        </div>
    </div>

    {{-- === SECTION 3: Progres Fisik & QC === --}}
    <div class="section">
        <div class="section-header">
            <div class="section-num"><span>3</span></div>
            <div class="section-title">Evaluasi Progres Fisik &amp; Kualitas (Quality Control)</div>
        </div>
        <div class="data-row">
            <div class="data-label">Target Progress Rencana:</div>
            <div class="data-value">{{ $projectAudit->qc_progress_target }}%</div>
        </div>
        <div class="data-row">
            <div class="data-label">Realisasi Lapangan Aktual:</div>
            <div class="data-value {{ $projectAudit->qc_progress_actual < $projectAudit->qc_progress_target ? 'warning' : '' }}">
                {{ $projectAudit->qc_progress_actual }}%
                @if($projectAudit->qc_progress_actual < $projectAudit->qc_progress_target)
                    (Deviasi: {{ round($projectAudit->qc_progress_target - $projectAudit->qc_progress_actual, 2) }}% Terlambat)
                @endif
            </div>
        </div>
        <div class="data-row">
            <div class="data-label">Kualitas Material:</div>
            <div class="data-value">{{ strtoupper($projectAudit->qc_material_quality) }}</div>
        </div>
        <span class="badge {{ $projectAudit->qc_spec_conformity ? 'badge-green' : 'badge-red' }}">
            {{ $projectAudit->qc_spec_conformity ? 'MATERIAL SESUAI SPESIFIKASI KONTRAK' : 'PERINGATAN: MATERIAL TIDAK SESUAI SPEK KONTRAK' }}
        </span>
        <div class="notes-box">
            <strong>Catatan Evaluasi Fisik &amp; Mutu</strong>
            {{ $projectAudit->notes_quality ?? 'Tidak ada catatan.' }}
        </div>
    </div>

    {{-- === SECTION 4: K3 === --}}
    <div class="section">
        <div class="section-header">
            <div class="section-num"><span>4</span></div>
            <div class="section-title">Audit Keselamatan Kerja (K3)</div>
        </div>
        <div class="check-grid">
            @php
                $k3s = [
                    'Patuhi SOP K3 Konstruksi' => $projectAudit->k3_compliance,
                    'Penggunaan APD Lengkap' => $projectAudit->k3_ppe_used,
                    'Ketersediaan Alat P3K / Pemadam' => $projectAudit->k3_risk_mitigated
                ];
            @endphp
            @foreach($k3s as $label => $checked)
            <div class="check-col" style="width:33%">
                <span class="{{ $checked ? 'check-ok' : 'check-fail' }}">{{ $checked ? '&#10003;' : '&#10007;' }}</span>
                {{ $label }}
            </div>
            @endforeach
        </div>
        <div class="notes-box">
            <strong>Catatan Keselamatan K3</strong>
            {{ $projectAudit->notes_k3 ?? 'Tidak ada catatan.' }}
        </div>
    </div>

    {{-- === SECTION 5: Sumber Daya === --}}
    <div class="section">
        <div class="section-header">
            <div class="section-num"><span>5</span></div>
            <div class="section-title">Kesesuaian Waktu &amp; Sumber Daya</div>
        </div>
        <div class="data-row">
            <div class="data-label">Jumlah Pekerja Lapangan:</div>
            <div class="data-value">{{ $projectAudit->resource_worker_count }} Orang</div>
        </div>
        <div class="data-row">
            <div class="data-label">Alat Berat / Pendukung:</div>
            <div class="data-value">{{ $projectAudit->resource_heavy_equipment ?? 'Tidak menggunakan alat berat' }}</div>
        </div>
        <div class="data-row">
            <div class="data-label">Durasi Pengerjaan Aktual:</div>
            <div class="data-value">{{ $projectAudit->resource_duration_days }} Hari</div>
        </div>
        <div class="notes-box">
            <strong>Catatan Alokasi Pekerja &amp; Durasi</strong>
            {{ $projectAudit->notes_resources ?? 'Tidak ada catatan.' }}
        </div>
    </div>

    {{-- === RECOMMENDATION === --}}
    <div class="recommendation-box">
        <div class="rec-title">&#9888; Kesimpulan &amp; Rekomendasi Auditor</div>
        <p>{{ $projectAudit->general_recommendation ?? 'Tidak ada rekomendasi khusus yang diberikan.' }}</p>
    </div>

    {{-- === SIGNATURE === --}}
    <div class="signature-area">
        <div class="sig-col">
            <div class="sig-label">Auditor Pemeriksa,</div>
            <div class="sig-name">{{ $projectAudit->auditor->name ?? 'Auditor Internal' }}</div>
            <div class="sig-id">NIP/ID: {{ $projectAudit->auditor->id ?? '-' }}</div>
        </div>
        <div class="sig-col">
            <div class="sig-label">Mengetahui, Perwakilan Kontraktor</div>
            <div class="sig-name">_____________________</div>
            <div class="sig-id">Tanda Tangan &amp; Cap Perusahaan</div>
        </div>
    </div>

    <div class="footer">
        <div class="footer-left">Laporan ini digenerate secara otomatis oleh Probis CMS &mdash; Dokumen resmi, harap simpan dengan baik.</div>
        <div class="footer-right">{{ now()->format('d M Y') }}</div>
    </div>
</body>
</html>
