@extends('layouts.app')

@section('title', 'Daftar Audit Kontraktor')

@section('breadcrumb')
<li class="inline-flex items-center">
    <svg class="h-6 w-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/></svg>
    <a href="{{ route('auditor.project-audit.index') }}" class="ml-1 text-sm font-medium text-gray-700 hover:text-indigo-600 dark:text-gray-400 dark:hover:text-white md:ml-2">Audit Proyek</a>
</li>
@endsection

@section('content')
<div class="space-y-6">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-gray-900 dark:text-white">Audit Proyek & Kontraktor</h1>
            <p class="text-sm text-gray-600 dark:text-gray-400">Kelola hasil pengecekan kelayakan dokumen, progres fisik, K3, keuangan, dan sumber daya proyek di lapangan.</p>
        </div>
        <a href="{{ route('auditor.project-audit.create') }}" class="inline-flex items-center gap-2 rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow hover:bg-indigo-500 transition">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Buat Audit Baru
        </a>
    </div>

    <!-- Search/Filter -->
    <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-800 dark:bg-gray-900">
        <form action="{{ route('auditor.project-audit.index') }}" method="GET" class="flex flex-col gap-4 sm:flex-row">
            <div class="flex-1">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nomor audit atau nomor WO..." 
                    class="block w-full rounded-xl border-gray-300 bg-gray-50 dark:bg-gray-850 dark:border-gray-700 text-gray-900 dark:text-white px-4 py-2.5 text-sm focus:border-indigo-500 focus:ring-indigo-500">
            </div>
            <div class="w-full sm:w-48">
                <select name="status" class="block w-full rounded-xl border-gray-300 bg-gray-50 dark:bg-gray-800 dark:border-gray-700 text-gray-900 dark:text-white px-4 py-2.5 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                    <option value="">Semua Status</option>
                    <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Draft</option>
                    <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Selesai / Final</option>
                </select>
            </div>
            <button type="submit" class="rounded-xl bg-gray-900 px-5 py-2.5 text-sm font-semibold text-white hover:bg-gray-800 dark:bg-slate-800 dark:hover:bg-slate-700 transition">
                Filter
            </button>
        </form>
    </div>

    <!-- Table List -->
    <div class="rounded-2xl border border-gray-200 bg-white shadow-sm dark:border-gray-800 dark:bg-gray-900 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-gray-500 dark:text-gray-400">
                <thead class="bg-gray-50 text-xs font-semibold uppercase text-gray-700 dark:bg-gray-800 dark:text-gray-300">
                    <tr>
                        <th class="px-6 py-4">No. Audit</th>
                        <th class="px-6 py-4">Dokumen Acuan (AWO)</th>
                        <th class="px-6 py-4">Hasil Evaluasi Aspek</th>
                        <th class="px-6 py-4">Tanggal Audit</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
                    @forelse($audits as $audit)
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/40">
                        <td class="px-6 py-4">
                            <div class="font-bold text-gray-900 dark:text-white">{{ $audit->audit_number }}</div>
                            <div class="text-[10px] text-gray-600 dark:text-gray-400">Auditor: {{ $audit->auditor->name ?? 'System' }}</div>
                        </td>
                        <td class="px-6 py-4">
                            @if($audit->assemblyWorkOrder)
                                <div class="text-sm font-semibold text-gray-900 dark:text-white">{{ $audit->assemblyWorkOrder->document_number }}</div>
                                <div class="text-xs text-gray-600 dark:text-gray-400 font-mono">BOM: {{ $audit->assemblyWorkOrder->bom->name ?? 'N/A' }}</div>
                            @else
                                <span class="text-xs text-gray-600 dark:text-gray-400 italic">Tanpa Acuan WO</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 space-y-1">
                            <div class="flex flex-wrap gap-1">
                                <!-- Doc check badge -->
                                @php
                                    $docsComplete = $audit->doc_legalitas && $audit->doc_rab && $audit->doc_time_schedule && $audit->doc_kontrak;
                                @endphp
                                <span class="inline-flex rounded px-1.5 py-0.5 text-[9px] font-bold {{ $docsComplete ? 'bg-emerald-50 text-emerald-700 border border-emerald-200 dark:bg-emerald-950/20' : 'bg-amber-50 text-amber-700 border border-amber-200 dark:bg-amber-950/20' }}">
                                    ADM: {{ $docsComplete ? 'Lengkap' : 'Belum Lengkap' }}
                                </span>
                                <!-- Financial Markup Overrun badge -->
                                <span class="inline-flex rounded px-1.5 py-0.5 text-[9px] font-bold {{ $audit->financial_cost_overrun > 0 ? 'bg-red-50 text-red-700 border border-red-200 dark:bg-red-950/20' : 'bg-emerald-50 text-emerald-700 border border-emerald-200 dark:bg-emerald-950/20' }}">
                                    Keu: {{ $audit->financial_cost_overrun > 0 ? 'Overrun Rp '.number_format($audit->financial_cost_overrun, 0, ',', '.') : 'Ok' }}
                                </span>
                                <!-- QC spec check badge -->
                                <span class="inline-flex rounded px-1.5 py-0.5 text-[9px] font-bold {{ $audit->qc_spec_conformity ? 'bg-emerald-50 text-emerald-700 border border-emerald-200 dark:bg-emerald-950/20' : 'bg-red-50 text-red-700 border border-red-200 dark:bg-red-950/20' }}">
                                    QC: {{ $audit->qc_spec_conformity ? 'Sesuai Spek' : 'Kurang Spek' }}
                                </span>
                                <!-- K3 check badge -->
                                @php
                                    $k3Ok = $audit->k3_compliance && $audit->k3_ppe_used && $audit->k3_risk_mitigated;
                                @endphp
                                <span class="inline-flex rounded px-1.5 py-0.5 text-[9px] font-bold {{ $k3Ok ? 'bg-emerald-50 text-emerald-700 border border-emerald-200 dark:bg-emerald-950/20' : 'bg-red-50 text-red-700 border border-red-200 dark:bg-red-950/20' }}">
                                    K3: {{ $k3Ok ? 'Patuh' : 'Melanggar APD' }}
                                </span>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-xs font-semibold text-gray-650 dark:text-gray-400">
                            {{ $audit->audit_date->format('d/m/Y') }}
                        </td>
                        <td class="px-6 py-4">
                            <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold {{ $audit->status === 'completed' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200 dark:bg-emerald-950/40 dark:text-emerald-400' : 'bg-gray-50 text-gray-700 border border-gray-250 dark:bg-gray-800 dark:text-gray-300' }} border">
                                {{ $audit->status === 'completed' ? 'Selesai / Final' : 'Draft / Rencana' }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <div class="inline-flex items-center gap-2">
                                <a href="{{ route('auditor.project-audit.show', $audit->id) }}" class="rounded-lg border border-gray-300 px-3 py-1.5 text-xs font-semibold text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-800 transition">
                                    Detail Laporan
                                </a>
                                <a href="{{ route('auditor.project-audit.edit', $audit->id) }}" class="rounded-lg border border-gray-300 px-3 py-1.5 text-xs font-semibold text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-800 transition">
                                    Edit
                                </a>
                                <form action="{{ route('auditor.project-audit.destroy', $audit->id) }}" method="POST" onsubmit="return confirm('Hapus lembar audit ini?')" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="rounded-lg bg-red-50 px-3 py-1.5 text-xs font-semibold text-red-600 hover:bg-red-100 transition dark:bg-red-950/20 dark:text-red-400">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center text-gray-400">Belum ada lembar audit kontraktor yang dibuat.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($audits->hasPages())
        <div class="border-t border-gray-200 dark:border-gray-800 px-6 py-4">
            {{ $audits->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
