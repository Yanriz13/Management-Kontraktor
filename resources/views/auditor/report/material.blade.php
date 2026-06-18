@extends('layouts.app')

@section('title', 'Laporan Aliran Material')

@section('breadcrumb')
<li class="inline-flex items-center">
    <svg class="h-6 w-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/></svg>
    <a href="{{ route('auditor.report.index') }}" class="ml-1 text-sm font-medium text-gray-700 hover:text-indigo-600 dark:text-gray-400 dark:hover:text-white md:ml-2">Laporan</a>
</li>
<li class="inline-flex items-center">
    <svg class="h-6 w-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/></svg>
    <span class="ml-1 text-sm font-medium text-gray-500 dark:text-gray-400 md:ml-2">Aliran Material</span>
</li>
@endsection

@section('content')
<div class="space-y-6">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between print:hidden">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-gray-900 dark:text-white">Laporan Rekapitulasi Aliran Material</h1>
            <p class="text-sm text-gray-500 dark:text-gray-400">Periode: {{ $request->date_from ? \Carbon\Carbon::parse($request->date_from)->format('d M Y') : 'Awal' }} s/d {{ $request->date_to ? \Carbon\Carbon::parse($request->date_to)->format('d M Y') : 'Sekarang' }}</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('auditor.report.material.pdf', request()->only(['date_from','date_to'])) }}"
               class="inline-flex items-center gap-2 rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-indigo-500 transition shadow no-ajax"
               target="_blank">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                Unduh Laporan PDF
            </a>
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
            <h3 class="text-base font-semibold text-gray-800 uppercase mt-1">Laporan Rekapitulasi Aliran Material</h3>
            <p class="text-xs text-gray-500 mt-1">Rentang Tanggal: {{ $request->date_from ? \Carbon\Carbon::parse($request->date_from)->format('d/m/Y') : 'Awal' }} s/d {{ $request->date_to ? \Carbon\Carbon::parse($request->date_to)->format('d/m/Y') : 'Sekarang' }}</p>
        </div>

        <!-- Receipts Block (Material Masuk) -->
        <div class="space-y-4">
            <h3 class="text-lg font-bold text-gray-900 dark:text-white border-l-4 border-indigo-600 pl-3">1. Rekap Penerimaan Material (Masuk)</h3>
        
        <div class="rounded-2xl border border-gray-200 bg-white shadow-sm dark:border-gray-800 dark:bg-gray-900 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-gray-500 dark:text-gray-400">
                    <thead class="bg-gray-50 text-xs font-semibold uppercase text-gray-700 dark:bg-gray-800 dark:text-gray-300">
                        <tr>
                            <th class="px-6 py-3">No. Penerimaan</th>
                            <th class="px-6 py-3">Tanggal Masuk</th>
                            <th class="px-6 py-3">Vendor / Suplier</th>
                            <th class="px-6 py-3">Material</th>
                            <th class="px-6 py-3 text-right">Kuantitas Diterima</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
                        @php $hasReceipts = false; @endphp
                        @foreach($receipts as $rec)
                            @foreach($rec->items as $item)
                            @php $hasReceipts = true; @endphp
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/40">
                                <td class="px-6 py-4 font-mono text-xs font-bold text-gray-900 dark:text-white">
                                    {{ $rec->document_number }}
                                </td>
                                <td class="px-6 py-4 text-xs">
                                    {{ $rec->receipt_date->format('d/m/Y') }}
                                </td>
                                <td class="px-6 py-4 text-sm font-semibold">
                                    {{ $rec->vendor->name }}
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-sm font-semibold text-gray-880 dark:text-gray-200">{{ $item->material->name }}</div>
                                    <div class="text-xs font-mono text-gray-400">{{ $item->material->code }}</div>
                                </td>
                                <td class="px-6 py-4 text-right font-bold text-gray-950 dark:text-white text-sm">
                                    {{ number_format($item->quantity, 4) }} {{ $item->unit }}
                                </td>
                            </tr>
                            @endforeach
                        @endforeach
                        @if(!$hasReceipts)
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-gray-400">Tidak ada penerimaan material terkonfirmasi dalam rentang tanggal.</td>
                        </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Issues Block (Material Keluar) -->
    <div class="space-y-4 pt-4">
        <h3 class="text-lg font-bold text-gray-900 dark:text-white border-l-4 border-amber-600 pl-3">2. Rekap Pengeluaran Material (Keluar)</h3>
        
        <div class="rounded-2xl border border-gray-200 bg-white shadow-sm dark:border-gray-800 dark:bg-gray-900 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-gray-500 dark:text-gray-400">
                    <thead class="bg-gray-50 text-xs font-semibold uppercase text-gray-700 dark:bg-gray-800 dark:text-gray-300">
                        <tr>
                            <th class="px-6 py-3">No. Pengeluaran</th>
                            <th class="px-6 py-3">Tanggal Keluar</th>
                            <th class="px-6 py-3">Tujuan / Deskripsi</th>
                            <th class="px-6 py-3">Material</th>
                            <th class="px-6 py-3 text-right">Kuantitas Dikeluarkan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
                        @php $hasIssues = false; @endphp
                        @foreach($issues as $iss)
                            @foreach($iss->items as $item)
                            @php $hasIssues = true; @endphp
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/40">
                                <td class="px-6 py-4 font-mono text-xs font-bold text-gray-900 dark:text-white">
                                    {{ $iss->document_number }}
                                </td>
                                <td class="px-6 py-4 text-xs">
                                    {{ $iss->issue_date->format('d/m/Y') }}
                                </td>
                                <td class="px-6 py-4 text-sm">
                                    {{ $iss->notes ?? 'Pengeluaran Perakitan Lapangan' }}
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-sm font-semibold text-gray-880 dark:text-gray-200">{{ $item->material->name }}</div>
                                    <div class="text-xs font-mono text-gray-405">{{ $item->material->code }}</div>
                                </td>
                                <td class="px-6 py-4 text-right font-bold text-gray-950 dark:text-white text-sm">
                                    {{ number_format($item->quantity, 4) }} {{ $item->unit }}
                                </td>
                            </tr>
                            @endforeach
                        @endforeach
                        @if(!$hasIssues)
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-gray-400">Tidak ada pengeluaran material terkonfirmasi dalam rentang tanggal.</td>
                        </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    </div> {{-- end of printable-report --}}
</div>
@endsection

