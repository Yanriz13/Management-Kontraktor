<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Laporan Audit - {{ $projectAudit->audit_number }}</title>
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

        /* === HEADER === */
        .page-header-table { width: 100%; border-collapse: collapse; margin-bottom: 15px; }
        .page-header-table td { border: none; padding: 0; vertical-align: top; }
        .header-left { width: 60%; }
        .header-right { width: 40%; text-align: right; }
        
        .report-label { font-size: 9px; text-transform: uppercase; font-weight: bold; color: #f97316; letter-spacing: 1px; }
        .audit-number { font-size: 14px; font-weight: bold; color: #0f172a; margin-top: 3px; }
        
        .status-badge { display: inline-block; padding: 4px 10px; border-radius: 4px; font-size: 8px; font-weight: bold; border: 1px solid; text-transform: uppercase; }
        .status-completed { background: #d1fae5; color: #065f46; border-color: #a7f3d0; }
        .status-draft { background: #fef3c7; color: #92400e; border-color: #fcd34d; }
        
        .date-info { font-size: 8px; color: #64748b; margin-top: 6px; line-height: 1.5; }
        .date-info strong { color: #334155; }

        /* === META GRID === */
        .meta-table { width: 100%; border-collapse: collapse; background: #f8fafc; border: 1px solid #cbd5e1; border-radius: 6px; margin-bottom: 15px; }
        .meta-table td { padding: 8px 12px; vertical-align: top; border: none; width: 50%; }
        .meta-table td:first-child { border-right: 1px solid #cbd5e1; }
        .meta-label { font-size: 7.5px; text-transform: uppercase; letter-spacing: 0.5px; font-weight: bold; color: #64748b; display: block; margin-bottom: 3px; }
        .meta-value { font-size: 9.5px; font-weight: bold; color: #0f172a; }
        .meta-sub { font-size: 8px; color: #64748b; margin-top: 2px; }

        /* === SECTIONS === */
        .section-block { margin-bottom: 15px; page-break-inside: avoid; border: 1px solid #e2e8f0; border-radius: 6px; padding: 12px; }
        .section-header-table { width: 100%; border-collapse: collapse; margin-bottom: 10px; }
        .section-header-table td { border: none; padding: 0; vertical-align: middle; }
        .section-num-td { width: 25px; }
        .section-num-box { display: inline-block; width: 18px; height: 18px; line-height: 18px; text-align: center; background: #0f172a; color: #fff; font-size: 9px; font-weight: bold; border-radius: 4px; }
        .section-title { font-size: 10px; font-weight: bold; color: #0f172a; text-transform: uppercase; }

        /* Checklist grid */
        .check-table { width: 100%; border-collapse: collapse; margin-bottom: 10px; }
        .check-table td { border: none; padding: 4px 6px; font-size: 8.5px; color: #334155; vertical-align: middle; }
        .check-ok { color: #16a34a; font-weight: bold; font-size: 10px; }
        .check-fail { color: #dc2626; font-weight: bold; font-size: 10px; }

        /* Data rows */
        .data-table { width: 100%; border-collapse: collapse; margin-bottom: 8px; }
        .data-table td { border: none; padding: 4px 0; font-size: 8.5px; }
        .data-label { color: #64748b; width: 40%; }
        .data-value { font-weight: bold; color: #0f172a; width: 60%; }
        .data-value.warning { color: #ea580c; }
        .data-value.danger { color: #dc2626; }

        /* Badge inline */
        .badge { display: inline-block; padding: 3px 8px; border-radius: 4px; font-size: 8px; font-weight: bold; border: 1px solid; margin-bottom: 8px; text-transform: uppercase; }
        .badge-red { background: #fef2f2; color: #991b1b; border-color: #fecaca; }
        .badge-green { background: #f0fdf4; color: #166534; border-color: #bbf7d0; }

        /* Notes box */
        .notes-box { background: #f8fafc; border: 1px solid #cbd5e1; border-left: 3px solid #0f172a; border-radius: 0 4px 4px 0; padding: 6px 10px; font-size: 8.5px; color: #334155; line-height: 1.4; margin-top: 4px; }
        .notes-box strong { font-size: 7.5px; text-transform: uppercase; letter-spacing: 0.5px; color: #64748b; display: block; margin-bottom: 2px; }

        /* Recommendation box */
        .recommendation-box { background: #fff7ed; border: 1px solid #ffedd5; border-left: 4px solid #f97316; border-radius: 0 6px 6px 0; padding: 12px; margin-top: 15px; page-break-inside: avoid; }
        .recommendation-box .rec-title { font-size: 10px; font-weight: bold; color: #ea580c; margin-bottom: 5px; text-transform: uppercase; }
        .recommendation-box p { font-size: 8.5px; color: #7c2d12; line-height: 1.5; }

        /* Signature */
        .signature-table { width: 100%; border-collapse: collapse; margin-top: 30px; border-top: 1px solid #cbd5e1; padding-top: 15px; page-break-inside: avoid; }
        .signature-table td { border: none; padding: 15px 10px 0 10px; width: 50%; text-align: center; vertical-align: top; }
        .sig-label { font-size: 8.5px; color: #64748b; margin-bottom: 50px; }
        .sig-space { height: 55px; }
        .sig-name { font-size: 9.5px; font-weight: bold; color: #0f172a; border-top: 1px solid #94a3b8; display: inline-block; min-width: 150px; padding-top: 4px; }
        .sig-id { font-size: 7.5px; color: #94a3b8; margin-top: 2px; }

        /* Footer */
        .footer { margin-top: 20px; border-top: 1px solid #e2e8f0; padding-top: 8px; display: table; width: 100%; font-size: 7.5px; color: #94a3b8; }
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

    <!-- DOCUMENT HEADER -->
    <table class="page-header-table">
        <tr>
            <td class="header-left">
                <div class="report-label">Laporan Hasil Pemeriksaan Audit Kontraktor</div>
                <div class="audit-number">{{ $projectAudit->audit_number }}</div>
            </td>
            <td class="header-right">
                <span class="status-badge {{ $projectAudit->status === 'completed' ? 'status-completed' : 'status-draft' }}">
                    {{ $projectAudit->status === 'completed' ? 'Laporan Final' : 'Draft Audit' }}
                </span>
                <div class="date-info">
                    Tgl. Audit: <strong>{{ $projectAudit->audit_date->format('d F Y') }}</strong><br>
                    Auditor: <strong>{{ $projectAudit->auditor->name ?? 'N/A' }}</strong><br>
                    Cetak: {{ now()->format('d/m/Y H:i') }}
                </div>
            </td>
        </tr>
    </table>

    <!-- META REFERENCE -->
    <table class="meta-table">
        <tr>
            <td>
                <span class="meta-label">Proyek Terkait / Work Order</span>
                @if($projectAudit->assemblyWorkOrder)
                    <span class="meta-value">{{ $projectAudit->assemblyWorkOrder->document_number }}</span>
                    <div class="meta-sub">BOM Unit: {{ $projectAudit->assemblyWorkOrder->bom->name ?? 'N/A' }}</div>
                @else
                    <span class="meta-value" style="color: #94a3b8; font-style: italic;">Tanpa Acuan Work Order</span>
                @endif
            </td>
            <td>
                <span class="meta-label">Detail Progress Fisik</span>
                @if($projectAudit->assemblyWorkOrder)
                    <span class="meta-value">{{ number_format($projectAudit->assemblyWorkOrder->actual_quantity, 2) }} / {{ number_format($projectAudit->assemblyWorkOrder->planned_quantity, 2) }} {{ $projectAudit->assemblyWorkOrder->bom->product_unit ?? '' }}</span>
                    <div class="meta-sub">Aktual / Rencana Kerja</div>
                @else
                    <span class="meta-value" style="color: #94a3b8; font-style: italic;">Tidak ada data terhubung</span>
                @endif
            </td>
        </tr>
    </table>

    <!-- SECTION 1: Pemeriksaan Dokumen -->
    <div class="section-block">
        <table class="section-header-table">
            <tr>
                <td class="section-num-td"><span class="section-num-box">1</span></td>
                <td><h2 class="section-title">Pemeriksaan Dokumen &amp; Administrasi</h2></td>
            </tr>
        </table>
        
        <table class="check-table">
            @php
                $docs = [
                    'Dokumen Legalitas' => $projectAudit->doc_legalitas,
                    'Rencana Anggaran Biaya (RAB)' => $projectAudit->doc_rab,
                    'Time Schedule / Kurva S' => $projectAudit->doc_time_schedule,
                    'Kontrak Kerja / SPK' => $projectAudit->doc_kontrak
                ];
                $docKeys = array_keys($docs);
            @endphp
            <tr>
                @for($col = 0; $col < 2; $col++)
                <td style="width: 50%;">
                    <table style="width:100%; border-collapse:collapse;">
                        @for($row = 0; $row < 2; $row++)
                            @php $index = $col * 2 + $row; $label = $docKeys[$index]; $checked = $docs[$label]; @endphp
                            <tr>
                                <td style="width: 15px; padding: 2px 0;">
                                    <span class="{{ $checked ? 'check-ok' : 'check-fail' }}">{!! $checked ? '&#10003;' : '&#10007;' !!}</span>
                                </td>
                                <td style="padding: 2px 0;">{{ $label }}</td>
                            </tr>
                        @endfor
                    </table>
                </td>
                @endfor
            </tr>
        </table>

        <div class="notes-box">
            <strong>Catatan Temuan Administrasi</strong>
            {{ $projectAudit->notes_admin ?? 'Tidak ada catatan.' }}
        </div>
    </div>

    <!-- SECTION 2: Audit Keuangan -->
    <div class="section-block">
        <table class="section-header-table">
            <tr>
                <td class="section-num-td"><span class="section-num-box">2</span></td>
                <td><h2 class="section-title">Audit Keuangan &amp; Penagihan</h2></td>
            </tr>
        </table>

        <table class="data-table">
            <tr>
                <td class="data-label">Kemajuan Fisik yang Dicocokkan</td>
                <td class="data-value">: {{ $projectAudit->financial_progress_physical }}%</td>
            </tr>
            <tr>
                <td class="data-label">Nominal Invoice / Termyn</td>
                <td class="data-value">: Rp {{ number_format($projectAudit->financial_billing_invoice, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td class="data-label">Cost Overrun (Bengkak Biaya)</td>
                <td class="data-value {{ $projectAudit->financial_cost_overrun > 0 ? 'danger' : '' }}">: Rp {{ number_format($projectAudit->financial_cost_overrun, 0, ',', '.') }}</td>
            </tr>
        </table>

        <div class="badge {{ $projectAudit->financial_markup_check ? 'badge-red' : 'badge-green' }}">
            {{ $projectAudit->financial_markup_check ? 'Peringatan: Ditemukan Indikasi Mark-Up Harga Material' : 'Status: Bebas Indikasi Mark-Up / Harga Material Wajar' }}
        </div>

        <div class="notes-box">
            <strong>Catatan Temuan Keuangan</strong>
            {{ $projectAudit->notes_financial ?? 'Tidak ada catatan.' }}
        </div>
    </div>

    <!-- SECTION 3: Progres Fisik & QC -->
    <div class="section-block">
        <table class="section-header-table">
            <tr>
                <td class="section-num-td"><span class="section-num-box">3</span></td>
                <td><h2 class="section-title">Evaluasi Progres Fisik &amp; Kualitas (QC)</h2></td>
            </tr>
        </table>

        <table class="data-table">
            <tr>
                <td class="data-label">Target Progress Rencana</td>
                <td class="data-value">: {{ $projectAudit->qc_progress_target }}%</td>
            </tr>
            <tr>
                <td class="data-label">Realisasi Lapangan Aktual</td>
                <td class="data-value {{ $projectAudit->qc_progress_actual < $projectAudit->qc_progress_target ? 'warning' : '' }}">
                    : {{ $projectAudit->qc_progress_actual }}%
                    @if($projectAudit->qc_progress_actual < $projectAudit->qc_progress_target)
                        (Deviasi: {{ round($projectAudit->qc_progress_target - $projectAudit->qc_progress_actual, 2) }}% Terlambat)
                    @endif
                </td>
            </tr>
            <tr>
                <td class="data-label">Kualitas Material</td>
                <td class="data-value">: {{ strtoupper($projectAudit->qc_material_quality) }}</td>
            </tr>
        </table>

        <div class="badge {{ $projectAudit->qc_spec_conformity ? 'badge-green' : 'badge-red' }}">
            {{ $projectAudit->qc_spec_conformity ? 'Status: Material Sesuai Spesifikasi Kontrak' : 'Peringatan: Material Tidak Sesuai Spek Kontrak' }}
        </div>

        <div class="notes-box">
            <strong>Catatan Evaluasi Fisik &amp; Mutu</strong>
            {{ $projectAudit->notes_quality ?? 'Tidak ada catatan.' }}
        </div>
    </div>

    <!-- SECTION 4: K3 -->
    <div class="section-block">
        <table class="section-header-table">
            <tr>
                <td class="section-num-td"><span class="section-num-box">4</span></td>
                <td><h2 class="section-title">Audit Keselamatan Kerja (K3)</h2></td>
            </tr>
        </table>

        <table class="check-table">
            @php
                $k3s = [
                    'Patuhi SOP K3 Konstruksi' => $projectAudit->k3_compliance,
                    'Penggunaan APD Lengkap' => $projectAudit->k3_ppe_used,
                    'Ketersediaan Alat P3K / Pemadam' => $projectAudit->k3_risk_mitigated
                ];
                $k3Keys = array_keys($k3s);
            @endphp
            <tr>
                <td style="width: 50%;">
                    <table style="width:100%; border-collapse:collapse;">
                        <tr>
                            <td style="width: 15px; padding: 2px 0;">
                                <span class="{{ $k3s[$k3Keys[0]] ? 'check-ok' : 'check-fail' }}">{!! $k3s[$k3Keys[0]] ? '&#10003;' : '&#10007;' !!}</span>
                            </td>
                            <td style="padding: 2px 0;">{{ $k3Keys[0] }}</td>
                        </tr>
                        <tr>
                            <td style="width: 15px; padding: 2px 0;">
                                <span class="{{ $k3s[$k3Keys[1]] ? 'check-ok' : 'check-fail' }}">{!! $k3s[$k3Keys[1]] ? '&#10003;' : '&#10007;' !!}</span>
                            </td>
                            <td style="padding: 2px 0;">{{ $k3Keys[1] }}</td>
                        </tr>
                    </table>
                </td>
                <td style="width: 50%;">
                    <table style="width:100%; border-collapse:collapse;">
                        <tr>
                            <td style="width: 15px; padding: 2px 0;">
                                <span class="{{ $k3s[$k3Keys[2]] ? 'check-ok' : 'check-fail' }}">{!! $k3s[$k3Keys[2]] ? '&#10003;' : '&#10007;' !!}</span>
                            </td>
                            <td style="padding: 2px 0;">{{ $k3Keys[2] }}</td>
                        </tr>
                        <tr>
                            <td style="width: 15px; padding: 2px 0;">&nbsp;</td>
                            <td style="padding: 2px 0; color: #94a3b8; font-style: italic;">(Audit Aspek Keselamatan)</td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>

        <div class="notes-box">
            <strong>Catatan Keselamatan K3</strong>
            {{ $projectAudit->notes_k3 ?? 'Tidak ada catatan.' }}
        </div>
    </div>

    <!-- SECTION 5: Sumber Daya -->
    <div class="section-block">
        <table class="section-header-table">
            <tr>
                <td class="section-num-td"><span class="section-num-box">5</span></td>
                <td><h2 class="section-title">Kesesuaian Waktu &amp; Sumber Daya</h2></td>
            </tr>
        </table>

        <table class="data-table">
            <tr>
                <td class="data-label">Jumlah Pekerja Lapangan</td>
                <td class="data-value">: {{ $projectAudit->resource_worker_count }} Orang</td>
            </tr>
            <tr>
                <td class="data-label">Alat Berat / Pendukung</td>
                <td class="data-value">: {{ $projectAudit->resource_heavy_equipment ?? 'Tidak menggunakan alat berat' }}</td>
            </tr>
            <tr>
                <td class="data-label">Durasi Pengerjaan Aktual</td>
                <td class="data-value">: {{ $projectAudit->resource_duration_days }} Hari</td>
            </tr>
        </table>

        <div class="notes-box">
            <strong>Catatan Alokasi Pekerja &amp; Durasi</strong>
            {{ $projectAudit->notes_resources ?? 'Tidak ada catatan.' }}
        </div>
    </div>

    <!-- RECOMMENDATION -->
    <div class="recommendation-box">
        <div class="rec-title">&#9888; Kesimpulan &amp; Rekomendasi Auditor</div>
        <p>{{ $projectAudit->general_recommendation ?? 'Tidak ada rekomendasi khusus yang diberikan.' }}</p>
    </div>

    <!-- SIGNATURE AREA -->
    <table class="signature-table">
        <tr>
            <td>
                <div class="sig-label">Auditor Pemeriksa,</div>
                <div class="sig-space"></div>
                <div class="sig-name">{{ $projectAudit->auditor->name ?? 'Auditor Internal' }}</div>
                <div class="sig-id">ID Auditor: {{ $projectAudit->auditor->id ?? '-' }}</div>
            </td>
            <td>
                <div class="sig-label">Mengetahui, Perwakilan Kontraktor</div>
                <div class="sig-space"></div>
                <div class="sig-name">_____________________</div>
                <div class="sig-id">Tanda Tangan &amp; Cap Perusahaan</div>
            </td>
        </tr>
    </table>

    <!-- FOOTER -->
    <div class="footer">
        <div class="footer-left">Laporan Audit Resmi dari Probis CMS. Dokumen ini sah dan mengikat untuk verifikasi mutu proyek konstruksi.</div>
        <div class="footer-right">Dicetak: {{ now()->format('d M Y') }}</div>
    </div>
</body>
</html>
