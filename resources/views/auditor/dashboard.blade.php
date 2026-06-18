@extends('layouts.app')

@section('title', 'Dashboard Auditor')

@section('content')
<div class="space-y-8">
    <!-- Header Section -->
    <div class="flex flex-col gap-2 md:flex-row md:items-center md:justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-gray-900 dark:text-white sm:text-3xl">Dashboard Auditor</h1>
            <p class="text-sm text-gray-500 dark:text-gray-400">Pusat Pemeriksaan Audit Kontraktor: Kepatuhan Dokumen, Keuangan, Mutu Kualitas Fisik, K3, dan Sumber Daya Lapangan.</p>
        </div>
        <a href="{{ route('auditor.project-audit.create') }}" class="inline-flex items-center gap-2 rounded-xl bg-indigo-600 px-4 py-2 text-xs font-semibold text-white shadow hover:bg-indigo-500 transition">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Buat Lembar Audit Baru
        </a>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <!-- Card 1: Total Audits -->
        <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-800 dark:bg-gray-900">
            <div class="flex items-center gap-4">
                <div class="rounded-xl bg-indigo-50 p-3 text-indigo-600 dark:bg-indigo-950/50 dark:text-indigo-400">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2" />
                    </svg>
                </div>
                <div>
                    <p class="text-xs font-medium text-gray-500 dark:text-gray-400">Total Audit Proyek</p>
                    <h4 class="text-2xl font-bold text-gray-900 dark:text-white">{{ $stats['total_audits'] }} Dokumen</h4>
                </div>
            </div>
        </div>

        <!-- Card 2: Doc Completeness Rate -->
        <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-800 dark:bg-gray-900">
            <div class="flex items-center gap-4">
                <div class="rounded-xl bg-blue-50 p-3 text-blue-600 dark:bg-blue-950/50 dark:text-blue-400">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                </div>
                <div>
                    <p class="text-xs font-medium text-gray-500 dark:text-gray-400">Kelengkapan ADM & RAB</p>
                    <h4 class="text-2xl font-bold text-gray-900 dark:text-white">{{ $stats['doc_completeness_rate'] }}%</h4>
                </div>
            </div>
        </div>

        <!-- Card 3: K3 Safety Rate -->
        <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-800 dark:bg-gray-900">
            <div class="flex items-center gap-4">
                <div class="rounded-xl bg-emerald-50 p-3 text-emerald-600 dark:bg-emerald-950/50 dark:text-emerald-400">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                    </svg>
                </div>
                <div>
                    <p class="text-xs font-medium text-gray-500 dark:text-gray-400">Kepatuhan K3 & APD</p>
                    <h4 class="text-2xl font-bold text-gray-900 dark:text-white">{{ $stats['k3_compliance_rate'] }}%</h4>
                </div>
            </div>
        </div>

        <!-- Card 4: Cost Overrun -->
        <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-800 dark:bg-gray-900">
            <div class="flex items-center gap-4">
                <div class="rounded-xl bg-red-50 p-3 text-red-600 dark:bg-red-950/50 dark:text-red-400">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <div>
                    <p class="text-xs font-medium text-gray-500 dark:text-gray-400">Total Pembengkakan Biaya</p>
                    <h4 class="text-lg font-bold text-red-600">Rp {{ number_format($stats['total_cost_overrun'], 0, ',', '.') }}</h4>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        <!-- Recent Project Contractor Audits -->
        <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-800 dark:bg-gray-900 lg:col-span-2">
            <div class="mb-4 flex items-center justify-between">
                <h3 class="text-base font-bold text-gray-900 dark:text-white">Audit Proyek Terbaru</h3>
                <a href="{{ route('auditor.project-audit.index') }}" class="text-xs font-semibold text-indigo-600 dark:text-indigo-400 hover:underline">Semua Audit</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-gray-500 dark:text-gray-400">
                    <thead class="bg-gray-50 text-xs font-semibold uppercase text-gray-700 dark:bg-gray-800 dark:text-gray-300">
                        <tr>
                            <th class="px-4 py-3">No. Audit</th>
                            <th class="px-4 py-3">Work Order</th>
                            <th class="px-4 py-3">Overrun</th>
                            <th class="px-4 py-3">Fisik (%)</th>
                            <th class="px-4 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                        @forelse($recentAudits as $audit)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/40">
                            <td class="px-4 py-3 font-semibold text-gray-900 dark:text-white">{{ $audit->audit_number }}</td>
                            <td class="px-4 py-3 text-xs">{{ $audit->assemblyWorkOrder->document_number ?? 'N/A' }}</td>
                            <td class="px-4 py-3 text-xs {{ $audit->financial_cost_overrun > 0 ? 'text-red-600 font-bold' : '' }}">
                                Rp {{ number_format($audit->financial_cost_overrun, 0, ',', '.') }}
                            </td>
                            <td class="px-4 py-3 text-xs font-semibold text-gray-900 dark:text-white">{{ $audit->financial_progress_physical }}%</td>
                            <td class="px-4 py-3 text-right">
                                <a href="{{ route('auditor.project-audit.show', $audit->id) }}" class="rounded bg-indigo-50 px-2 py-1 text-xs font-semibold text-indigo-600 hover:bg-indigo-100 dark:bg-indigo-950/40 dark:text-indigo-400">
                                    Lihat
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="px-4 py-8 text-center text-gray-400">Belum ada audit proyek disubmit.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Sidebar Activity Logs / Info -->
        <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-800 dark:bg-gray-900">
            <h3 class="text-base font-bold text-gray-900 dark:text-white mb-4">Audit Trail Sistem</h3>
            <div class="space-y-4">
                @forelse($recentActivities as $activity)
                <div class="border-l-2 border-indigo-500 pl-3 py-1">
                    <p class="text-xs font-semibold text-gray-900 dark:text-white">{{ $activity->description }}</p>
                    <p class="text-[10px] text-gray-500 dark:text-gray-400 mt-0.5">Oleh: {{ $activity->causer->name ?? 'System' }} • {{ $activity->created_at->diffForHumans() }}</p>
                </div>
                @empty
                <p class="text-xs text-gray-400 italic">Belum ada aktivitas trail terekam.</p>
                @endforelse
            </div>
            <div class="mt-4 pt-4 border-t border-gray-100 dark:border-gray-800">
                <a href="{{ route('auditor.audit-log.index') }}" class="text-xs font-semibold text-indigo-600 dark:text-indigo-400 hover:underline block text-center">Lihat Semua Trail Log</a>
            </div>
        </div>
    </div>
</div>
@endsection
