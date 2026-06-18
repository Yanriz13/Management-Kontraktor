@extends('layouts.app')

@section('title', 'Detail Jurnal Audit')

@section('breadcrumb')
<li class="inline-flex items-center">
    <svg class="h-6 w-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/></svg>
    <a href="{{ route('auditor.audit-log.index') }}" class="ml-1 text-sm font-medium text-gray-700 hover:text-indigo-600 dark:text-gray-400 dark:hover:text-white md:ml-2">Audit Log</a>
</li>
<li class="inline-flex items-center">
    <svg class="h-6 w-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/></svg>
    <span class="ml-1 text-sm font-medium text-gray-500 dark:text-gray-400 md:ml-2">Detail</span>
</li>
@endsection

@section('content')
<div class="space-y-6 max-w-4xl">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-gray-900 dark:text-white">Detail Transaksi Audit</h1>
            <p class="text-sm text-gray-500 dark:text-gray-400">Payload log mentah, metadata objek target, dan pelacakan state perubahan data.</p>
        </div>
        <a href="{{ route('auditor.audit-log.index') }}" class="rounded-xl border border-gray-300 bg-white px-4 py-2.5 text-sm font-semibold text-gray-700 hover:bg-gray-50 transition dark:bg-gray-800 dark:text-gray-300 dark:border-gray-700 dark:hover:bg-gray-700">
            Kembali
        </a>
    </div>

    <!-- Metadata Details -->
    <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-800 dark:bg-gray-900 space-y-4">
        <h3 class="text-base font-bold text-gray-900 dark:text-white border-b pb-3 border-gray-100 dark:border-gray-800">Metadata Tindakan</h3>
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 text-sm">
            <div>
                <span class="text-xs text-gray-405 font-medium block">Aksi / Deskripsi:</span>
                <strong class="text-gray-900 dark:text-white text-base mt-0.5 block">{{ $activity->description }}</strong>
            </div>
            <div>
                <span class="text-xs text-gray-405 font-medium block">Timestamp:</span>
                <strong class="text-gray-900 dark:text-white mt-0.5 block">{{ $activity->created_at->format('d F Y H:i:s') }} ({{ $activity->created_at->diffForHumans() }})</strong>
            </div>
            <div>
                <span class="text-xs text-gray-405 font-medium block">Pelaksana (Causer ID):</span>
                <strong class="text-gray-900 dark:text-white mt-0.5 block">
                    {{ $activity->causer->name ?? 'System Action' }} 
                    @if($activity->causer)
                        <span class="text-xs font-mono text-gray-400">([ID: {{ $activity->causer_id }}] — {{ $activity->causer->getRoleNames()->first() }})</span>
                    @endif
                </strong>
            </div>
            <div>
                <span class="text-xs text-gray-405 font-medium block">Target Objek (Subject):</span>
                <strong class="text-gray-900 dark:text-white mt-0.5 block font-mono">
                    {{ $activity->subject_type ? class_basename($activity->subject_type) : 'None' }} 
                    @if($activity->subject_id)
                        <span class="text-xs text-gray-400">[ID: {{ $activity->subject_id }}]</span>
                    @endif
                </strong>
            </div>
        </div>
    </div>

    @php
        $props = $activity->properties ? $activity->properties->toArray() : [];
        $attributes = $props['attributes'] ?? [];
        $old = $props['old'] ?? [];
        $hasDiff = !empty($attributes) || !empty($old);
        $allKeys = $hasDiff ? array_unique(array_merge(array_keys($attributes), array_keys($old))) : [];

        // Key translation map for human readable audit logs
        $keyLabels = [
            // Common Attributes
            'id' => 'ID Objek',
            'name' => 'Nama',
            'code' => 'Kode / Seri',
            'status' => 'Status',
            'description' => 'Deskripsi',
            'notes' => 'Catatan',
            'created_at' => 'Waktu Dibuat',
            'updated_at' => 'Waktu Diperbarui',
            'deleted_at' => 'Waktu Dihapus',
            
            // User Attributes
            'email' => 'Alamat Email',
            'password' => 'Kata Sandi',
            'role' => 'Peran (Role)',
            
            // Material Attributes
            'category' => 'Kategori',
            'unit' => 'Satuan',
            'price' => 'Harga Satuan',
            'min_stock' => 'Stok Minimum',
            'vendor_id' => 'ID Vendor',

            // License Attributes
            'license_key' => 'Kunci Lisensi',
            'company_name' => 'Nama Perusahaan',
            'contact_email' => 'Email Kontak',
            'contact_phone' => 'Telepon Kontak',
            'max_users' => 'Batas Pengguna',
            'issued_at' => 'Tanggal Diterbitkan',
            'expired_at' => 'Tanggal Kadaluarsa',
            'is_active' => 'Status Lisensi Aktif',
            
            // Assembly Work Order (AWO) / Proyek Attributes
            'document_number' => 'Nomor Dokumen',
            'bom_id' => 'ID Bill of Materials (BOM)',
            'qty_target' => 'Target Produksi/Kuantitas',
            'qty_actual' => 'Realisasi Kuantitas Aktual',
            'start_date' => 'Tanggal Mulai',
            'due_date' => 'Tenggat Waktu',
            'qc_status' => 'Status QC / Persetujuan',
            'qc_notes' => 'Catatan QC',
            'worker_count' => 'Jumlah Pekerja',
            'duration_days' => 'Durasi Pekerjaan (Hari)',
            
            // Material Receipt & Issue Attributes
            'receive_date' => 'Tanggal Penerimaan',
            'supplier_name' => 'Nama Supplier / Pemasok',
            'received_by' => 'Diterima Oleh (ID User)',
            'issue_date' => 'Tanggal Pengeluaran',
            'project_name' => 'Nama Proyek Tujuan',
            'issued_by' => 'Dikeluarkan Oleh (ID User)',
            
            // Stock Opname
            'opname_date' => 'Tanggal Opname',
            'conducted_by' => 'Petugas Opname (ID User)',
            
            // Return Material
            'return_date' => 'Tanggal Pengembalian',
            'assembly_work_order_id' => 'ID Assembly Work Order (AWO)',
            
            // Project Audit Attributes
            'audit_number' => 'Nomor Audit',
            'auditor_id' => 'ID Auditor',
            'audit_date' => 'Tanggal Pelaksanaan Audit',
            'doc_legalitas' => 'Dokumen Legalitas Lengkap',
            'doc_rab' => 'Dokumen RAB Lengkap',
            'doc_time_schedule' => 'Time Schedule Tersedia',
            'doc_kontrak' => 'Dokumen Kontrak Kerja Lengkap',
            'notes_admin' => 'Catatan Administrasi & Dokumen',
            'financial_progress_physical' => 'Persentase Progres Fisik (RAB)',
            'financial_billing_invoice' => 'Mencocokkan Tagihan/Termyn',
            'financial_markup_check' => 'Deteksi Mark-up Harga',
            'financial_cost_overrun' => 'Pembengkakan Biaya (Cost Overrun)',
            'notes_financial' => 'Catatan Keuangan & Penagihan',
            'qc_progress_target' => 'Target Progres Fisik (%)',
            'qc_progress_actual' => 'Realisasi Progres Fisik (%)',
            'qc_material_quality' => 'Kualitas Material Fisik',
            'qc_spec_conformity' => 'Kesesuaian Spesifikasi Teknis',
            'notes_quality' => 'Catatan Progres Fisik & Kualitas',
            'k3_compliance' => 'Kepatuhan Standar Keselamatan Kerja',
            'k3_ppe_used' => 'Penggunaan APD Lengkap',
            'k3_risk_mitigated' => 'Mitigasi Risiko Lokasi Kerja',
            'notes_k3' => 'Catatan K3 / Safety',
            'resource_worker_count' => 'Jumlah Pekerja Konstruksi',
            'resource_heavy_equipment' => 'Alat Berat yang Digunakan',
            'resource_duration_days' => 'Durasi Pengerjaan Proyek (Hari)',
            'notes_resources' => 'Catatan Waktu & Sumber Daya',
            'general_recommendation' => 'Rekomendasi Akhir Auditor',
            'avg_physical_progress' => 'Rata-rata Progres Fisik (%)',
            'safety_percentage' => 'Persentase Kepatuhan K3 (%)',
            'cost_overrun_pct' => 'Persentase Pembengkakan Biaya (%)',
            'price_markup_detected' => 'Deteksi Mark-up Harga',
            'overrun_detected' => 'Deteksi Pembengkakan Biaya',
        ];

        $formatValue = function($key, $value) {
            if ($value === null || $value === '' || $value === '-') {
                return '<span class="text-gray-400 dark:text-gray-600 italic">kosong</span>';
            }
            
            // Mask password fields
            if (strpos($key, 'password') !== false) {
                return '<span class="text-gray-400 font-mono">********</span>';
            }

            // Handle dates
            $dateKeys = ['created_at', 'updated_at', 'deleted_at', 'audit_date', 'start_date', 'due_date', 'receive_date', 'issue_date', 'opname_date', 'return_date', 'issued_at', 'expired_at', 'confirmed_at'];
            if (in_array($key, $dateKeys)) {
                try {
                    if (is_numeric($value)) {
                        return date('d F Y H:i:s', $value);
                    }
                    $date = \Carbon\Carbon::parse($value);
                    return $date->translatedFormat('d F Y H:i:s');
                } catch (\Exception $e) {
                    return e($value);
                }
            }

            // Handle money/currency
            $moneyKeys = ['price', 'financial_billing_invoice', 'financial_cost_overrun'];
            if (in_array($key, $moneyKeys) || (strpos($key, 'cost') !== false && is_numeric($value)) || (strpos($key, 'price') !== false && is_numeric($value))) {
                return '<span class="font-semibold text-gray-900 dark:text-white">Rp ' . number_format((float)$value, 0, ',', '.') . '</span>';
            }

            // Handle percentages
            $pctKeys = ['financial_progress_physical', 'qc_progress_target', 'qc_progress_actual', 'avg_physical_progress', 'safety_percentage', 'cost_overrun_pct'];
            if (in_array($key, $pctKeys) || (strpos($key, 'progress') !== false && is_numeric($value) && $value <= 100)) {
                return '<span class="font-semibold text-indigo-600 dark:text-indigo-400">' . $value . '%</span>';
            }

            // Handle arrays
            if (is_array($value)) {
                return '<pre class="text-xs font-mono bg-gray-50 dark:bg-gray-800 p-1.5 rounded overflow-x-auto select-all">' . e(json_encode($value, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT)) . '</pre>';
            }

            // Handle booleans
            $boolFields = [
                'doc_legalitas', 'doc_rab', 'doc_time_schedule', 'doc_kontrak',
                'financial_markup_check', 'qc_spec_conformity',
                'k3_compliance', 'k3_ppe_used', 'k3_risk_mitigated', 'is_active',
                'price_markup_detected', 'overrun_detected'
            ];
            if (in_array($key, $boolFields) || is_bool($value) || $value === '1' || $value === '0' || $value === 1 || $value === 0) {
                if (in_array($key, $boolFields) || is_bool($value)) {
                    $valBool = filter_var($value, FILTER_VALIDATE_BOOLEAN);
                    if ($valBool) {
                        return '<span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-bold bg-emerald-100 text-emerald-800 dark:bg-emerald-950/50 dark:text-emerald-300">Ya / Terpenuhi</span>';
                    } else {
                        return '<span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-bold bg-rose-100 text-rose-800 dark:bg-rose-950/50 dark:text-rose-300">Tidak / Belum</span>';
                    }
                }
            }

            return e($value);
        };
    @endphp

    <!-- Parsed State comparison Table -->
    <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-800 dark:bg-gray-900 space-y-4">
        <h3 class="text-base font-bold text-gray-900 dark:text-white">Detail Perubahan Data (State Comparison)</h3>
        
        @if($hasDiff)
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs border border-gray-200 dark:border-gray-800">
                    <thead class="bg-gray-50 text-gray-750 dark:bg-gray-800 dark:text-gray-300 font-semibold uppercase">
                        <tr>
                            <th class="px-6 py-3 border-b border-gray-200 dark:border-gray-800">Atribut Data / Parameter</th>
                            <th class="px-6 py-3 border-b border-gray-200 dark:border-gray-800">Sebelum Perubahan (Lama)</th>
                            <th class="px-6 py-3 border-b border-gray-200 dark:border-gray-800">Setelah Perubahan (Baru)</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-800 text-gray-650 dark:text-gray-300">
                        @foreach($allKeys as $key)
                            @php
                                $oldVal = $old[$key] ?? null;
                                $newVal = $attributes[$key] ?? null;
                                $isChanged = $oldVal !== $newVal;
                                $label = $keyLabels[$key] ?? ucwords(str_replace('_', ' ', $key));
                                
                                $oldFormatted = $formatValue($key, $oldVal);
                                $newFormatted = $formatValue($key, $newVal);
                            @endphp
                            <tr class="{{ $isChanged ? 'bg-indigo-50/20 dark:bg-indigo-950/10' : '' }} hover:bg-gray-50/50 dark:hover:bg-gray-800/20 transition">
                                <td class="px-6 py-3.5 border-b border-gray-100 dark:border-gray-800">
                                    <span class="text-sm font-semibold text-gray-900 dark:text-white block">{{ $label }}</span>
                                    <span class="text-[10px] font-mono text-gray-400 block mt-0.5">{{ $key }}</span>
                                </td>
                                <td class="px-6 py-3.5 border-b border-gray-100 dark:border-gray-800 break-all">
                                    {!! $oldFormatted !!}
                                </td>
                                <td class="px-6 py-3.5 border-b border-gray-100 dark:border-gray-800 break-all">
                                    {!! $newFormatted !!}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @elseif(!empty($props))
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs border border-gray-200 dark:border-gray-800">
                    <thead class="bg-gray-50 text-gray-750 dark:bg-gray-800 dark:text-gray-300 font-semibold uppercase">
                        <tr>
                            <th class="px-6 py-3 border-b border-gray-200 dark:border-gray-800">Parameter</th>
                            <th class="px-6 py-3 border-b border-gray-200 dark:border-gray-800">Nilai Parameter</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-800 text-gray-650 dark:text-gray-300">
                        @foreach($props as $key => $val)
                            @php
                                $label = $keyLabels[$key] ?? ucwords(str_replace('_', ' ', $key));
                                $valFormatted = $formatValue($key, $val);
                            @endphp
                            <tr class="hover:bg-gray-50/50 dark:hover:bg-gray-800/20 transition">
                                <td class="px-6 py-3.5 border-b border-gray-100 dark:border-gray-800">
                                    <span class="text-sm font-semibold text-gray-900 dark:text-white block">{{ $label }}</span>
                                    <span class="text-[10px] font-mono text-gray-400 block mt-0.5">{{ $key }}</span>
                                </td>
                                <td class="px-6 py-3.5 border-b border-gray-100 dark:border-gray-800 break-all">
                                    {!! $valFormatted !!}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="p-6 text-center text-gray-450 italic dark:text-gray-555">
                Tidak ada perubahan data terperinci yang dicatat untuk tindakan ini.
            </div>
        @endif
    </div>

    <!-- JSON Payload Viewer (Collapsed by default) -->
    <details class="group rounded-2xl border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-800 dark:bg-gray-900">
        <summary class="flex justify-between items-center font-bold text-gray-900 dark:text-white cursor-pointer select-none text-sm">
            <span>Lihat Payload JSON Mentah (Untuk Tim Teknis)</span>
            <svg class="h-4 w-4 transform group-open:rotate-180 transition" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
            </svg>
        </summary>
        <div class="mt-4 bg-gray-950 p-4 rounded-xl border border-gray-900 dark:border-gray-800 overflow-x-auto shadow-inner">
            <pre class="text-xs font-mono text-emerald-400 leading-relaxed select-all"><code>{{ json_encode($activity->properties, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) }}</code></pre>
        </div>
    </details>
</div>
@endsection
