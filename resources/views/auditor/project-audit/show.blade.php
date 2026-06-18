@extends('layouts.app')

@section('title', 'Laporan Audit Proyek - ' . $projectAudit->audit_number)

@section('breadcrumb')
<li class="inline-flex items-center">
    <svg class="h-6 w-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/></svg>
    <a href="{{ route('auditor.project-audit.index') }}" class="ml-1 text-sm font-medium text-gray-700 hover:text-indigo-600 dark:text-gray-400 dark:hover:text-white md:ml-2">Audit Proyek</a>
</li>
<li class="inline-flex items-center">
    <svg class="h-6 w-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/></svg>
    <span class="ml-1 text-sm font-medium text-gray-500 dark:text-gray-400 md:ml-2">Laporan</span>
</li>
@endsection

@section('content')
<div class="max-w-4xl mx-auto space-y-6 print:space-y-4 print:p-0">
    <!-- Header Actions (Hidden in Print) -->
    <div class="flex items-center justify-between print:hidden">
        <div class="flex items-center gap-2">
            <a href="{{ route('auditor.project-audit.index') }}" class="inline-flex items-center justify-center rounded-xl border border-gray-300 bg-white px-4 py-2 text-xs font-semibold text-gray-700 dark:bg-gray-800 dark:text-gray-300 hover:bg-gray-50 transition">
                Kembali
            </a>
            <a href="{{ route('auditor.project-audit.edit', $projectAudit->id) }}" class="inline-flex items-center justify-center rounded-xl border border-gray-300 bg-white px-4 py-2 text-xs font-semibold text-gray-700 dark:bg-gray-800 dark:text-gray-300 hover:bg-gray-50 transition">
                Edit Audit
            </a>
        </div>
        <a href="{{ route('auditor.project-audit.pdf', $projectAudit->id) }}"
           class="inline-flex items-center gap-2 rounded-xl bg-indigo-600 px-4 py-2 text-xs font-semibold text-white shadow hover:bg-indigo-500 transition no-ajax"
           target="_blank">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
            </svg>
            Unduh Laporan PDF
        </a>
    </div>

    <!-- MAIN REPORT CARD -->
    <div id="printable-report" class="rounded-2xl border border-gray-200 bg-white p-8 shadow-sm dark:border-gray-800 dark:bg-gray-900 print:border-none print:shadow-none print:p-0">
        <!-- Title Banner -->
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between border-b border-gray-200 dark:border-gray-800 pb-6">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-indigo-600 dark:text-indigo-400">Laporan Hasil Pemeriksaan Audit Kontraktor</span>
                <h2 class="text-2xl font-bold text-gray-900 dark:text-white mt-1">{{ $projectAudit->audit_number }}</h2>
                <p class="text-xs text-gray-650 dark:text-gray-400 mt-1">Tanggal Audit: <strong>{{ $projectAudit->audit_date->format('d F Y') }}</strong></p>
            </div>
            <div class="text-left sm:text-right">
                <span class="inline-flex rounded-full px-3 py-1 text-xs font-bold {{ $projectAudit->status === 'completed' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-amber-50 text-amber-700 border border-amber-200' }} border">
                    {{ $projectAudit->status === 'completed' ? 'STATUS: LAPORAN FINAL' : 'STATUS: DRAFT AUDIT' }}
                </span>
                <p class="text-[10px] text-gray-600 dark:text-gray-400 mt-1">Auditor: <strong>{{ $projectAudit->auditor->name ?? 'N/A' }}</strong></p>
            </div>
        </div>

        <!-- Reference details -->
        <div class="mt-6 p-4 rounded-xl bg-gray-50 dark:bg-gray-850 grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <h4 class="text-xs font-bold text-gray-600 dark:text-gray-400 uppercase">Proyek Terkait / Work Order</h4>
                @if($projectAudit->assemblyWorkOrder)
                    <p class="text-sm font-semibold text-gray-900 dark:text-white mt-1">{{ $projectAudit->assemblyWorkOrder->document_number }}</p>
                    <p class="text-xs text-gray-650 dark:text-gray-400 mt-0.5">BOM Unit: {{ $projectAudit->assemblyWorkOrder->bom->name ?? 'N/A' }}</p>
                @else
                    <p class="text-sm text-gray-600 dark:text-gray-400 italic mt-1">Tanpa Acuan Work Order</p>
                @endif
            </div>
            <div>
                <h4 class="text-xs font-bold text-gray-600 dark:text-gray-400 uppercase">Detail Progress Fisik Proyek</h4>
                @if($projectAudit->assemblyWorkOrder)
                    <p class="text-xs text-gray-900 dark:text-white mt-1">
                        Jumlah Rencana Unit: <strong>{{ number_format($projectAudit->assemblyWorkOrder->planned_quantity, 2) }}</strong> 
                        ({{ $projectAudit->assemblyWorkOrder->bom->product_unit }})
                    </p>
                    <p class="text-xs text-gray-650 dark:text-gray-400 mt-0.5">
                        Telah Dirakit Lapangan: <strong>{{ number_format($projectAudit->assemblyWorkOrder->actual_quantity, 2) }}</strong>
                    </p>
                @else
                    <p class="text-xs text-gray-600 dark:text-gray-400 mt-1">Tidak ada data kuantitas terhubung.</p>
                @endif
            </div>
        </div>

        <div class="mt-8 space-y-6">
            <!-- 1. Pemeriksaan Dokumen & Administrasi -->
            <div class="border-b border-gray-100 dark:border-gray-800 pb-5">
                <div class="flex items-center gap-2 mb-3">
                    <span class="flex h-5 w-5 items-center justify-center rounded-lg bg-indigo-50 text-indigo-700 text-[10px] font-bold">1</span>
                    <h3 class="text-sm font-bold text-gray-900 dark:text-white">Pemeriksaan Dokumen & Administrasi</h3>
                </div>
                <div class="grid grid-cols-2 gap-2 sm:grid-cols-4 mb-3">
                    @php
                        $docs = [
                            'Dokumen Legalitas' => $projectAudit->doc_legalitas,
                            'Rencana Anggaran Biaya' => $projectAudit->doc_rab,
                            'Time Schedule / Kurva S' => $projectAudit->doc_time_schedule,
                            'Kontrak Kerja / SPK' => $projectAudit->doc_kontrak
                        ];
                    @endphp
                    @foreach($docs as $label => $checked)
                        <div class="flex items-center gap-2 text-xs">
                            @if($checked)
                                <svg class="h-4 w-4 text-emerald-500 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                            @else
                                <svg class="h-4 w-4 text-red-500 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12"/></svg>
                            @endif
                            <span class="text-gray-700 dark:text-gray-300 font-medium">{{ $label }}</span>
                        </div>
                    @endforeach
                </div>
                <div class="text-xs text-gray-650 dark:text-gray-400 bg-gray-50 dark:bg-gray-850/50 p-3 rounded-lg">
                    <strong>Catatan Temuan Administrasi:</strong>
                    <p class="mt-1 leading-relaxed">{{ $projectAudit->notes_admin ?? 'Tidak ada catatan.' }}</p>
                </div>
            </div>

            <!-- 2. Audit Keuangan & Penagihan -->
            <div class="border-b border-gray-100 dark:border-gray-800 pb-5">
                <div class="flex items-center gap-2 mb-3">
                    <span class="flex h-5 w-5 items-center justify-center rounded-lg bg-indigo-50 text-indigo-700 text-[10px] font-bold">2</span>
                    <h3 class="text-sm font-bold text-gray-900 dark:text-white">Audit Keuangan & Penagihan</h3>
                </div>
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-3 mb-3 text-xs">
                    <div>
                        <span class="text-gray-500 block">Kemajuan Fisik Dicocokkan:</span>
                        <strong class="text-sm text-gray-900 dark:text-white">{{ $projectAudit->financial_progress_physical }}%</strong>
                    </div>
                    <div>
                        <span class="text-gray-500 block">Nominal Invoice Termyn:</span>
                        <strong class="text-sm text-gray-900 dark:text-white">Rp {{ number_format($projectAudit->financial_billing_invoice, 0, ',', '.') }}</strong>
                    </div>
                    <div>
                        <span class="text-gray-500 block">Cost Overrun (Bengkak Biaya):</span>
                        <strong class="text-sm {{ $projectAudit->financial_cost_overrun > 0 ? 'text-red-600' : 'text-gray-900 dark:text-white' }}">
                            Rp {{ number_format($projectAudit->financial_cost_overrun, 0, ',', '.') }}
                        </strong>
                    </div>
                </div>
                <div class="mb-3">
                    <span class="inline-flex rounded px-1.5 py-0.5 text-[9px] font-bold {{ $projectAudit->financial_markup_check ? 'bg-red-50 text-red-700 border border-red-200' : 'bg-emerald-50 text-emerald-700 border border-emerald-200' }}">
                        {{ $projectAudit->financial_markup_check ? 'DITEMUKAN INDIKASI MARK-UP HARGA MATERIAL' : 'BEBAS INDIKASI MARK-UP / HARGA MATERIAL WAJAR' }}
                    </span>
                </div>
                <div class="text-xs text-gray-650 dark:text-gray-400 bg-gray-50 dark:bg-gray-850/50 p-3 rounded-lg">
                    <strong>Catatan Temuan Keuangan:</strong>
                    <p class="mt-1 leading-relaxed">{{ $projectAudit->notes_financial ?? 'Tidak ada catatan.' }}</p>
                </div>
            </div>

            <!-- 3. Evaluasi Progres Fisik & Kualitas -->
            <div class="border-b border-gray-100 dark:border-gray-800 pb-5">
                <div class="flex items-center gap-2 mb-3">
                    <span class="flex h-5 w-5 items-center justify-center rounded-lg bg-indigo-50 text-indigo-700 text-[10px] font-bold">3</span>
                    <h3 class="text-sm font-bold text-gray-900 dark:text-white">Evaluasi Progres Fisik & Kualitas (Quality Control)</h3>
                </div>
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-3 mb-3 text-xs">
                    <div>
                        <span class="text-gray-500 block">Target Progress Rencana:</span>
                        <strong class="text-sm text-gray-900 dark:text-white">{{ $projectAudit->qc_progress_target }}%</strong>
                    </div>
                    <div>
                        <span class="text-gray-500 block">Realisasi Lapangan Aktual:</span>
                        <strong class="text-sm {{ $projectAudit->qc_progress_actual < $projectAudit->qc_progress_target ? 'text-amber-600' : 'text-gray-900 dark:text-white' }}">
                            {{ $projectAudit->qc_progress_actual }}%
                            @if($projectAudit->qc_progress_actual < $projectAudit->qc_progress_target)
                                (Deviasi Terlambat: {{ round($projectAudit->qc_progress_target - $projectAudit->qc_progress_actual, 2) }}%)
                            @endif
                        </strong>
                    </div>
                    <div>
                        <span class="text-gray-500 block">Kualitas Bahan:</span>
                        <span class="inline-flex rounded px-1.5 py-0.5 text-[10px] font-bold {{ $projectAudit->qc_material_quality === 'good' ? 'bg-emerald-50 text-emerald-700' : ($projectAudit->qc_material_quality === 'fair' ? 'bg-amber-50 text-amber-700' : 'bg-red-50 text-red-700') }}">
                            {{ strtoupper($projectAudit->qc_material_quality) }}
                        </span>
                    </div>
                </div>
                <div class="mb-3">
                    <span class="inline-flex rounded px-1.5 py-0.5 text-[9px] font-bold {{ $projectAudit->qc_spec_conformity ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-red-50 text-red-700 border border-red-200' }}">
                        {{ $projectAudit->qc_spec_conformity ? 'MATERIAL SESUAI DENGAN SPESIFIKASI KONTRAK AWAL' : 'PERINGATAN: TERDAPAT MATERIAL YANG TIDAK SESUAI SPEK KONTRAK' }}
                    </span>
                </div>
                <div class="text-xs text-gray-650 dark:text-gray-400 bg-gray-50 dark:bg-gray-850/50 p-3 rounded-lg">
                    <strong>Catatan Evaluasi Fisik & Mutu:</strong>
                    <p class="mt-1 leading-relaxed">{{ $projectAudit->notes_quality ?? 'Tidak ada catatan.' }}</p>
                </div>
            </div>

            <!-- 4. Audit Keselamatan Kerja (K3) -->
            <div class="border-b border-gray-100 dark:border-gray-800 pb-5">
                <div class="flex items-center gap-2 mb-3">
                    <span class="flex h-5 w-5 items-center justify-center rounded-lg bg-indigo-50 text-indigo-700 text-[10px] font-bold">4</span>
                    <h3 class="text-sm font-bold text-gray-900 dark:text-white">Audit Keselamatan Kerja (K3)</h3>
                </div>
                <div class="grid grid-cols-1 gap-2 sm:grid-cols-3 mb-3">
                    @php
                        $k3s = [
                            'Patuhi SOP K3 Konstruksi' => $projectAudit->k3_compliance,
                            'Penggunaan APD Lengkap' => $projectAudit->k3_ppe_used,
                            'Ketersediaan Alat P3K / Pemadam' => $projectAudit->k3_risk_mitigated
                        ];
                    @endphp
                    @foreach($k3s as $label => $checked)
                        <div class="flex items-center gap-2 text-xs">
                            @if($checked)
                                <svg class="h-4 w-4 text-emerald-500 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                            @else
                                <svg class="h-4 w-4 text-red-500 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12"/></svg>
                            @endif
                            <span class="text-gray-700 dark:text-gray-300 font-medium">{{ $label }}</span>
                        </div>
                    @endforeach
                </div>
                <div class="text-xs text-gray-655 dark:text-gray-400 bg-gray-50 dark:bg-gray-850/50 p-3 rounded-lg">
                    <strong>Catatan Keselamatan K3:</strong>
                    <p class="mt-1 leading-relaxed">{{ $projectAudit->notes_k3 ?? 'Tidak ada catatan.' }}</p>
                </div>
            </div>

            <!-- 5. Kesesuaian Waktu & Sumber Daya -->
            <div class="border-b border-gray-100 dark:border-gray-800 pb-5">
                <div class="flex items-center gap-2 mb-3">
                    <span class="flex h-5 w-5 items-center justify-center rounded-lg bg-indigo-50 text-indigo-700 text-[10px] font-bold">5</span>
                    <h3 class="text-sm font-bold text-gray-900 dark:text-white">Kesesuaian Waktu & Sumber Daya</h3>
                </div>
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-3 mb-3 text-xs">
                    <div>
                        <span class="text-gray-500 block">Jumlah Pekerja Lapangan:</span>
                        <strong class="text-sm text-gray-900 dark:text-white">{{ $projectAudit->resource_worker_count }} Orang</strong>
                    </div>
                    <div>
                        <span class="text-gray-500 block">Alat Berat / Pendukung Utama:</span>
                        <strong class="text-xs text-gray-900 dark:text-white">{{ $projectAudit->resource_heavy_equipment ?? 'Tidak menggunakan alat berat' }}</strong>
                    </div>
                    <div>
                        <span class="text-gray-500 block">Durasi Pengerjaan Aktual:</span>
                        <strong class="text-sm text-gray-900 dark:text-white">{{ $projectAudit->resource_duration_days }} Hari</strong>
                    </div>
                </div>
                <div class="text-xs text-gray-655 dark:text-gray-400 bg-gray-50 dark:bg-gray-850/50 p-3 rounded-lg">
                    <strong>Catatan Alokasi Pekerja & Durasi:</strong>
                    <p class="mt-1 leading-relaxed">{{ $projectAudit->notes_resources ?? 'Tidak ada catatan.' }}</p>
                </div>
            </div>

            <!-- REKOMENDASI MANAJERIAL -->
            <div class="rounded-xl border border-indigo-100 bg-indigo-50/50 p-5 dark:border-indigo-950/40 dark:bg-indigo-950/20">
                <div class="flex items-center gap-2 mb-3">
                    <svg class="h-5 w-5 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z" />
                    </svg>
                    <h3 class="text-sm font-bold text-gray-900 dark:text-white">Kesimpulan & Rekomendasi Auditor</h3>
                </div>
                <p class="text-xs leading-relaxed text-indigo-950 dark:text-indigo-200">{{ $projectAudit->general_recommendation ?? 'Tidak ada rekomendasi khusus yang diberikan.' }}</p>
            </div>
        </div>

        <!-- Signature Area for printing -->
        <div id="signature-area" class="mt-16 hidden print:grid grid-cols-2 gap-8 text-center text-xs">
            <div>
                <p class="text-gray-500">Auditor Pemeriksa,</p>
                <div class="h-20"></div>
                <p class="font-bold underline">{{ $projectAudit->auditor->name ?? 'Auditor Internal' }}</p>
                <p class="text-gray-400">NIP/ID: {{ $projectAudit->auditor->id }}</p>
            </div>
            <div>
                <p class="text-gray-500">Mengetahui, Perwakilan Kontraktor</p>
                <div class="h-20"></div>
                <p class="font-bold underline">_______________________</p>
                <p class="text-gray-400">Tanda Tangan & Cap Perusahaan</p>
            </div>
        </div>
</div>
@endsection



