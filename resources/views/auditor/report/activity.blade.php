@extends('layouts.app')

@section('title', 'Laporan Aktivitas Log')

@section('breadcrumb')
<li class="inline-flex items-center">
    <svg class="h-6 w-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/></svg>
    <a href="{{ route('auditor.report.index') }}" class="ml-1 text-sm font-medium text-gray-700 hover:text-indigo-600 dark:text-gray-400 dark:hover:text-white md:ml-2">Laporan</a>
</li>
<li class="inline-flex items-center">
    <svg class="h-6 w-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/></svg>
    <span class="ml-1 text-sm font-medium text-gray-500 dark:text-gray-400 md:ml-2">Aktivitas</span>
</li>
@endsection

@section('content')
<div class="space-y-6">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between print:hidden">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-gray-900 dark:text-white">Laporan Aktivitas Log</h1>
            <p class="text-sm text-gray-500 dark:text-gray-400">Periode: {{ \Carbon\Carbon::parse($request->date_from)->format('d M Y') }} s/d {{ \Carbon\Carbon::parse($request->date_to)->format('d M Y') }}</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('auditor.report.activity.pdf', request()->only(['date_from','date_to'])) }}"
               class="inline-flex items-center gap-2 rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-indigo-500 transition shadow no-ajax"
               target="_blank">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                Unduh Laporan PDF
            <a href="{{ route('auditor.report.index') }}" class="rounded-xl border border-gray-300 bg-white px-4 py-2.5 text-sm font-semibold text-gray-700 hover:bg-gray-50 transition dark:bg-gray-800 dark:text-gray-300 dark:border-gray-700 dark:hover:bg-gray-700">
                Kembali
            </a>
        </div>
    </div>

    <!-- Wrap the printable elements -->
    <div id="printable-report" class="bg-white p-6 rounded-2xl border border-gray-200 dark:border-gray-800 dark:bg-gray-900 shadow-sm space-y-6">
        <!-- Print Report Header -->
        <div id="print-header" class="hidden print:block text-center border-b pb-4 mb-6">
            <h2 class="text-xl font-bold text-gray-900">PROBIS CONTRACTOR MANAGEMENT SYSTEM</h2>
            <h3 class="text-base font-semibold text-gray-800 uppercase mt-1">Laporan Aktivitas Log Auditor</h3>
            <p class="text-xs text-gray-500 mt-1">Rentang Tanggal: {{ \Carbon\Carbon::parse($request->date_from)->format('d/m/Y') }} s/d {{ \Carbon\Carbon::parse($request->date_to)->format('d/m/Y') }}</p>
        </div>

        <!-- Table -->
        <div class="rounded-2xl border border-gray-200 bg-white shadow-sm dark:border-gray-800 dark:bg-gray-900 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-gray-500 dark:text-gray-400">
                <thead class="bg-gray-50 text-xs font-semibold uppercase text-gray-700 dark:bg-gray-800 dark:text-gray-300">
                    <tr>
                        <th class="px-6 py-4">Timestamp</th>
                        <th class="px-6 py-4">Pengguna (Causer)</th>
                        <th class="px-6 py-4">Deskripsi Tindakan</th>
                        <th class="px-6 py-4">Model Terkait</th>
                        <th class="px-6 py-4">ID Model</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
                    @forelse($activities as $act)
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/40">
                        <td class="px-6 py-4 text-xs font-mono text-gray-950 dark:text-white">
                            {{ $act->created_at->format('Y-m-d H:i:s') }}
                        </td>
                        <td class="px-6 py-4 text-xs font-bold text-gray-800 dark:text-gray-200">
                            {{ $act->causer->name ?? 'System Action' }} 
                            @if($act->causer)
                            <span class="text-[9px] text-gray-400 block font-normal font-sans">({{ $act->causer->getRoleNames()->first() }})</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-sm">
                            {{ $act->description }}
                        </td>
                        <td class="px-6 py-4 text-xs font-mono">
                            {{ class_basename($act->subject_type) ?? '-' }}
                        </td>
                        <td class="px-6 py-4 font-mono text-xs text-gray-900 dark:text-white">
                            {{ $act->subject_id ?? '-' }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center text-gray-400">Tidak ada log aktivitas dalam rentang tanggal tersebut.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    </div> {{-- end of printable-report --}}
</div>
@endsection

