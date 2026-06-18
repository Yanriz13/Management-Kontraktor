@extends('layouts.app')

@section('title', 'Edit Audit Kontraktor - ' . $projectAudit->audit_number)

@section('breadcrumb')
<li class="inline-flex items-center">
    <svg class="h-6 w-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/></svg>
    <a href="{{ route('auditor.project-audit.index') }}" class="ml-1 text-sm font-medium text-gray-700 hover:text-indigo-600 dark:text-gray-400 dark:hover:text-white md:ml-2">Audit Proyek</a>
</li>
<li class="inline-flex items-center">
    <svg class="h-6 w-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/></svg>
    <span class="ml-1 text-sm font-medium text-gray-500 dark:text-gray-400 md:ml-2">Edit</span>
</li>
@endsection

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div>
        <h1 class="text-2xl font-bold tracking-tight text-gray-900 dark:text-white">Edit Audit Lembar Kerja: {{ $projectAudit->audit_number }}</h1>
        <p class="text-sm text-gray-600 dark:text-gray-400">Sesuaikan atau lengkapi data hasil temuan dan rekomendasi auditor di lapangan.</p>
    </div>

    <form action="{{ route('auditor.project-audit.update', $projectAudit->id) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')

        <!-- SECTION 0: INFORMASI UMUM -->
        <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-800 dark:bg-gray-900">
            <h3 class="text-base font-bold text-gray-900 dark:text-white mb-4">Informasi Umum Proyek</h3>
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                <div>
                    <label for="assembly_work_order_id" class="block text-xs font-semibold text-gray-700 dark:text-gray-300">Referensi Work Order (AWO)</label>
                    <select name="assembly_work_order_id" id="assembly_work_order_id" class="mt-1 block w-full rounded-xl border-gray-300 bg-gray-50 dark:bg-gray-855 dark:border-gray-700 text-gray-900 dark:text-white px-3 py-2 text-xs focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="">-- Tanpa Acuan Work Order --</option>
                        @foreach($workOrders as $wo)
                            <option value="{{ $wo->id }}" {{ $projectAudit->assembly_work_order_id == $wo->id ? 'selected' : '' }}>
                                {{ $wo->document_number }} - {{ $wo->bom->name ?? 'N/A' }} ({{ ucfirst($wo->status) }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="audit_date" class="block text-xs font-semibold text-gray-700 dark:text-gray-300">Tanggal Pemeriksaan Audit</label>
                    <input type="date" name="audit_date" id="audit_date" value="{{ $projectAudit->audit_date->format('Y-m-d') }}" required class="mt-1 block w-full rounded-xl border-gray-300 bg-gray-50 dark:bg-gray-855 dark:border-gray-700 text-gray-900 dark:text-white px-3 py-2 text-xs focus:border-indigo-500 focus:ring-indigo-500">
                </div>
                <div>
                    <label for="status" class="block text-xs font-semibold text-gray-700 dark:text-gray-300">Status Lembar Audit</label>
                    <select name="status" id="status" class="mt-1 block w-full rounded-xl border-gray-300 bg-gray-50 dark:bg-gray-855 dark:border-gray-700 text-gray-900 dark:text-white px-3 py-2 text-xs focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="draft" {{ $projectAudit->status === 'draft' ? 'selected' : '' }}>Rencana / Draft (Bisa Diedit)</option>
                        <option value="completed" {{ $projectAudit->status === 'completed' ? 'selected' : '' }}>Selesai / Final (Kunci Lembar Audit)</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- SECTION 1: ADMINISTRASI & DOKUMEN -->
        <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-800 dark:bg-gray-900">
            <div class="flex items-center gap-2 mb-4">
                <span class="flex h-6 w-6 items-center justify-center rounded-lg bg-indigo-50 text-indigo-700 dark:bg-indigo-950/40 dark:text-indigo-400 text-xs font-bold">1</span>
                <h3 class="text-base font-bold text-gray-900 dark:text-white">Pemeriksaan Dokumen & Administrasi</h3>
            </div>
            <div class="space-y-4">
                <p class="text-xs text-gray-500">Verifikasi kelengkapan berkas kontrak kerja dan perencanaan legalitas proyek:</p>
                <div class="grid grid-cols-2 gap-4 sm:grid-cols-4">
                    <label class="flex items-center gap-2 text-xs font-medium text-gray-700 dark:text-gray-300 cursor-pointer">
                        <input type="checkbox" name="doc_legalitas" value="1" {{ $projectAudit->doc_legalitas ? 'checked' : '' }} class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-505 dark:bg-gray-850">
                        Dokumen Legalitas / Izin
                    </label>
                    <label class="flex items-center gap-2 text-xs font-medium text-gray-700 dark:text-gray-300 cursor-pointer">
                        <input type="checkbox" name="doc_rab" value="1" {{ $projectAudit->doc_rab ? 'checked' : '' }} class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-505 dark:bg-gray-850">
                        Dokumen RAB Proyek
                    </label>
                    <label class="flex items-center gap-2 text-xs font-medium text-gray-700 dark:text-gray-300 cursor-pointer">
                        <input type="checkbox" name="doc_time_schedule" value="1" {{ $projectAudit->doc_time_schedule ? 'checked' : '' }} class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-505 dark:bg-gray-850">
                        Kurva S / Time Schedule
                    </label>
                    <label class="flex items-center gap-2 text-xs font-medium text-gray-700 dark:text-gray-300 cursor-pointer">
                        <input type="checkbox" name="doc_kontrak" value="1" {{ $projectAudit->doc_kontrak ? 'checked' : '' }} class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-505 dark:bg-gray-850">
                        Kontrak Kerja / SPK
                    </label>
                </div>
                <div>
                    <label for="notes_admin" class="block text-xs font-semibold text-gray-700 dark:text-gray-300">Catatan Temuan Administrasi</label>
                    <textarea name="notes_admin" id="notes_admin" rows="3" placeholder="Tulis catatan kelengkapan hukum..." class="mt-1 block w-full rounded-xl border-gray-300 bg-gray-50 dark:bg-gray-850 dark:border-gray-700 text-gray-900 dark:text-white px-3 py-2 text-xs focus:border-indigo-500 focus:ring-indigo-500">{{ $projectAudit->notes_admin }}</textarea>
                </div>
            </div>
        </div>

        <!-- SECTION 2: KEUANGAN & PENAGIHAN -->
        <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-800 dark:bg-gray-900">
            <div class="flex items-center gap-2 mb-4">
                <span class="flex h-6 w-6 items-center justify-center rounded-lg bg-indigo-50 text-indigo-700 dark:bg-indigo-950/40 dark:text-indigo-400 text-xs font-bold">2</span>
                <h3 class="text-base font-bold text-gray-900 dark:text-white">Audit Keuangan & Penagihan</h3>
            </div>
            <div class="space-y-4">
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                    <div>
                        <label for="financial_progress_physical" class="block text-xs font-semibold text-gray-700 dark:text-gray-300">Realisasi Fisik Lapangan (%)</label>
                        <input type="number" step="0.01" min="0" max="100" name="financial_progress_physical" id="financial_progress_physical" value="{{ $projectAudit->financial_progress_physical }}" class="mt-1 block w-full rounded-xl border-gray-300 bg-gray-50 dark:bg-gray-850 dark:border-gray-700 text-gray-900 dark:text-white px-3 py-2 text-xs focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label for="financial_billing_invoice" class="block text-xs font-semibold text-gray-700 dark:text-gray-300">Nominal Invoice / Termyn Terbayar (Rp)</label>
                        <input type="number" min="0" name="financial_billing_invoice" id="financial_billing_invoice" value="{{ (int)$projectAudit->financial_billing_invoice }}" class="mt-1 block w-full rounded-xl border-gray-300 bg-gray-50 dark:bg-gray-850 dark:border-gray-700 text-gray-900 dark:text-white px-3 py-2 text-xs focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label for="financial_cost_overrun" class="block text-xs font-semibold text-gray-700 dark:text-gray-300">Pembengkakan Biaya / Cost Overrun (Rp)</label>
                        <input type="number" min="0" name="financial_cost_overrun" id="financial_cost_overrun" value="{{ (int)$projectAudit->financial_cost_overrun }}" class="mt-1 block w-full rounded-xl border-gray-300 bg-gray-50 dark:bg-gray-850 dark:border-gray-700 text-gray-900 dark:text-white px-3 py-2 text-xs focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                </div>
                <div class="pt-2">
                    <label class="flex items-center gap-2 text-xs font-medium text-gray-700 dark:text-gray-300 cursor-pointer">
                        <input type="checkbox" name="financial_markup_check" value="1" {{ $projectAudit->financial_markup_check ? 'checked' : '' }} class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-505 dark:bg-gray-850">
                        Indikasi Kecurangan / Mark-Up Harga Material Kontraktor
                    </label>
                </div>
                <div>
                    <label for="notes_financial" class="block text-xs font-semibold text-gray-700 dark:text-gray-300">Catatan Temuan Keuangan</label>
                    <textarea name="notes_financial" id="notes_financial" rows="3" placeholder="Tulis temuan mark-up..." class="mt-1 block w-full rounded-xl border-gray-300 bg-gray-50 dark:bg-gray-850 dark:border-gray-700 text-gray-900 dark:text-white px-3 py-2 text-xs focus:border-indigo-500 focus:ring-indigo-500">{{ $projectAudit->notes_financial }}</textarea>
                </div>
            </div>
        </div>

        <!-- SECTION 3: EVALUASI PROGRES FISIK & QC -->
        <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-800 dark:bg-gray-900">
            <div class="flex items-center gap-2 mb-4">
                <span class="flex h-6 w-6 items-center justify-center rounded-lg bg-indigo-50 text-indigo-700 dark:bg-indigo-950/40 dark:text-indigo-400 text-xs font-bold">3</span>
                <h3 class="text-base font-bold text-gray-900 dark:text-white">Evaluasi Progres Fisik & Kualitas (Quality Control)</h3>
            </div>
            <div class="space-y-4">
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                    <div>
                        <label for="qc_progress_target" class="block text-xs font-semibold text-gray-700 dark:text-gray-300">Target Rencana Progress (%)</label>
                        <input type="number" step="0.01" min="0" max="100" name="qc_progress_target" id="qc_progress_target" value="{{ $projectAudit->qc_progress_target }}" class="mt-1 block w-full rounded-xl border-gray-300 bg-gray-50 dark:bg-gray-850 dark:border-gray-700 text-gray-900 dark:text-white px-3 py-2 text-xs focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label for="qc_progress_actual" class="block text-xs font-semibold text-gray-700 dark:text-gray-300">Realisasi Fisik Progress (%)</label>
                        <input type="number" step="0.01" min="0" max="100" name="qc_progress_actual" id="qc_progress_actual" value="{{ $projectAudit->qc_progress_actual }}" class="mt-1 block w-full rounded-xl border-gray-300 bg-gray-50 dark:bg-gray-850 dark:border-gray-700 text-gray-900 dark:text-white px-3 py-2 text-xs focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label for="qc_material_quality" class="block text-xs font-semibold text-gray-700 dark:text-gray-300">Kualitas Mutu Material Fisik</label>
                        <select name="qc_material_quality" id="qc_material_quality" class="mt-1 block w-full rounded-xl border-gray-300 bg-gray-50 dark:bg-gray-850 dark:border-gray-700 text-gray-900 dark:text-white px-3 py-2 text-xs focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="good" {{ $projectAudit->qc_material_quality === 'good' ? 'selected' : '' }}>Baik / Sesuai Standar Mutu</option>
                            <option value="fair" {{ $projectAudit->qc_material_quality === 'fair' ? 'selected' : '' }}>Cukup / Ada Toleransi Kecil</option>
                            <option value="poor" {{ $projectAudit->qc_material_quality === 'poor' ? 'selected' : '' }}>Buruk / Cacat Material</option>
                        </select>
                    </div>
                </div>
                <div class="pt-2">
                    <label class="flex items-center gap-2 text-xs font-medium text-gray-700 dark:text-gray-300 cursor-pointer">
                        <input type="checkbox" name="qc_spec_conformity" value="1" {{ $projectAudit->qc_spec_conformity ? 'checked' : '' }} class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-505 dark:bg-gray-850">
                        Material & Dimensi Sesuai Spesifikasi Teknis Kontrak (Tidak Mengurangi Spek)
                    </label>
                </div>
                <div>
                    <label for="notes_quality" class="block text-xs font-semibold text-gray-700 dark:text-gray-300">Catatan Temuan Fisik & Quality Control</label>
                    <textarea name="notes_quality" id="notes_quality" rows="3" placeholder="Tulis catatan..." class="mt-1 block w-full rounded-xl border-gray-300 bg-gray-50 dark:bg-gray-850 dark:border-gray-700 text-gray-900 dark:text-white px-3 py-2 text-xs focus:border-indigo-500 focus:ring-indigo-500">{{ $projectAudit->notes_quality }}</textarea>
                </div>
            </div>
        </div>

        <!-- SECTION 4: AUDIT KELAYAKAN KESELAMATAN KERJA (K3) -->
        <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-800 dark:bg-gray-900">
            <div class="flex items-center gap-2 mb-4">
                <span class="flex h-6 w-6 items-center justify-center rounded-lg bg-indigo-50 text-indigo-700 dark:bg-indigo-950/40 dark:text-indigo-400 text-xs font-bold">4</span>
                <h3 class="text-base font-bold text-gray-900 dark:text-white">Audit Keselamatan Kerja (K3)</h3>
            </div>
            <div class="space-y-4">
                <p class="text-xs text-gray-500">Evaluasi kepatuhan keselamatan pekerja di lapangan:</p>
                <div class="grid grid-cols-1 gap-2 sm:grid-cols-3">
                    <label class="flex items-center gap-2 text-xs font-medium text-gray-700 dark:text-gray-300 cursor-pointer">
                        <input type="checkbox" name="k3_compliance" value="1" {{ $projectAudit->k3_compliance ? 'checked' : '' }} class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-505 dark:bg-gray-850">
                        Mematuhi Standard Operating Procedure K3
                    </label>
                    <label class="flex items-center gap-2 text-xs font-medium text-gray-700 dark:text-gray-300 cursor-pointer">
                        <input type="checkbox" name="k3_ppe_used" value="1" {{ $projectAudit->k3_ppe_used ? 'checked' : '' }} class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-505 dark:bg-gray-850">
                        Pekerja Menggunakan APD Lengkap (Helm, Rompi, Sepatu)
                    </label>
                    <label class="flex items-center gap-2 text-xs font-medium text-gray-700 dark:text-gray-300 cursor-pointer">
                        <input type="checkbox" name="k3_risk_mitigated" value="1" {{ $projectAudit->k3_risk_mitigated ? 'checked' : '' }} class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-505 dark:bg-gray-850">
                        Terdapat Mitigasi Risiko / Kotak P3K / Alat Pemadam
                    </label>
                </div>
                <div>
                    <label for="notes_k3" class="block text-xs font-semibold text-gray-700 dark:text-gray-300">Catatan Temuan Aspek Keselamatan Kerja (K3)</label>
                    <textarea name="notes_k3" id="notes_k3" rows="3" placeholder="Tulis detail temuan APD..." class="mt-1 block w-full rounded-xl border-gray-300 bg-gray-50 dark:bg-gray-855 dark:border-gray-700 text-gray-900 dark:text-white px-3 py-2 text-xs focus:border-indigo-500 focus:ring-indigo-500">{{ $projectAudit->notes_k3 }}</textarea>
                </div>
            </div>
        </div>

        <!-- SECTION 5: KESESUAIAN WAKTU & SUMBER DAYA -->
        <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-800 dark:bg-gray-900">
            <div class="flex items-center gap-2 mb-4">
                <span class="flex h-6 w-6 items-center justify-center rounded-lg bg-indigo-50 text-indigo-700 dark:bg-indigo-950/40 dark:text-indigo-400 text-xs font-bold">5</span>
                <h3 class="text-base font-bold text-gray-900 dark:text-white">Kesesuaian Waktu & Sumber Daya</h3>
            </div>
            <div class="space-y-4">
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                    <div>
                        <label for="resource_worker_count" class="block text-xs font-semibold text-gray-700 dark:text-gray-300">Jumlah Tenaga Kerja Lapangan (Orang)</label>
                        <input type="number" min="0" name="resource_worker_count" id="resource_worker_count" value="{{ $projectAudit->resource_worker_count }}" class="mt-1 block w-full rounded-xl border-gray-300 bg-gray-50 dark:bg-gray-850 dark:border-gray-700 text-gray-900 dark:text-white px-3 py-2 text-xs focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label for="resource_heavy_equipment" class="block text-xs font-semibold text-gray-700 dark:text-gray-300">Jenis Alat Berat / Pendukung Digunakan</label>
                        <input type="text" name="resource_heavy_equipment" id="resource_heavy_equipment" value="{{ $projectAudit->resource_heavy_equipment }}" placeholder="Contoh: Forklift, Welding Machine" class="mt-1 block w-full rounded-xl border-gray-300 bg-gray-50 dark:bg-gray-850 dark:border-gray-700 text-gray-900 dark:text-white px-3 py-2 text-xs focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label for="resource_duration_days" class="block text-xs font-semibold text-gray-700 dark:text-gray-300">Durasi Pengerjaan Berjalan (Hari)</label>
                        <input type="number" min="0" name="resource_duration_days" id="resource_duration_days" value="{{ $projectAudit->resource_duration_days }}" class="mt-1 block w-full rounded-xl border-gray-300 bg-gray-50 dark:bg-gray-850 dark:border-gray-700 text-gray-900 dark:text-white px-3 py-2 text-xs focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                </div>
                <div>
                    <label for="notes_resources" class="block text-xs font-semibold text-gray-700 dark:text-gray-300">Catatan Sumber Daya & Estimasi Durasi</label>
                    <textarea name="notes_resources" id="notes_resources" rows="3" placeholder="Tulis catatan..." class="mt-1 block w-full rounded-xl border-gray-300 bg-gray-50 dark:bg-gray-850 dark:border-gray-700 text-gray-900 dark:text-white px-3 py-2 text-xs focus:border-indigo-500 focus:ring-indigo-500">{{ $projectAudit->notes_resources }}</textarea>
                </div>
            </div>
        </div>

        <!-- REKOMENDASI UMUM -->
        <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-800 dark:bg-gray-900">
            <h3 class="text-base font-bold text-gray-900 dark:text-white mb-4">Rekomendasi / Solusi Penyelesaian Proyek</h3>
            <div>
                <label for="general_recommendation" class="block text-xs font-semibold text-gray-700 dark:text-gray-300">Rekomendasi Akhir Auditor</label>
                <textarea name="general_recommendation" id="general_recommendation" rows="4" placeholder="Tulis instruksi..." class="mt-1 block w-full rounded-xl border-gray-300 bg-gray-50 dark:bg-gray-855 dark:border-gray-700 text-gray-900 dark:text-white px-3 py-2 text-xs focus:border-indigo-500 focus:ring-indigo-500">{{ $projectAudit->general_recommendation }}</textarea>
            </div>
        </div>

        <!-- Buttons -->
        <div class="flex justify-end gap-3 pb-8">
            <a href="{{ route('auditor.project-audit.index') }}" class="rounded-xl border border-gray-300 px-5 py-2.5 text-sm font-semibold text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-800 transition">
                Batal
            </a>
            <button type="submit" class="rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white shadow hover:bg-indigo-500 transition">
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>
@endsection
