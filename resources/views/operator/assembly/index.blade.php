@extends('layouts.app')

@section('title', 'Operator Assembly Worksheet')

@section('breadcrumb')
<li class="inline-flex items-center">
    <svg class="h-6 w-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/></svg>
    <a href="{{ route('operator.assembly.index') }}" class="ml-1 text-sm font-medium text-gray-700 hover:text-indigo-600 dark:text-gray-400 dark:hover:text-white md:ml-2">Assembly</a>
</li>
@endsection

@section('content')
<div class="space-y-6">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-gray-900 dark:text-white">Lembar Kerja Perakitan (Assembly)</h1>
            <p class="text-sm text-gray-500 dark:text-gray-400">Pilih tugas perakitan unit modular yang telah disetujui QC untuk dikerjakan di lapangan.</p>
        </div>
        <a href="{{ route('operator.scan-qr.index') }}" class="inline-flex items-center gap-2 rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow hover:bg-indigo-500 transition">
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m0 11v1m5-6h-1m-11 0H3m15.364-6.364l-.707.707M6.343 17.657l-.707.707m0-12.728l.707.707m11.314 11.314l.707-.707M12 5a7 7 0 100 14 7 7 0 000-14z"/>
            </svg>
            Scan QR Code
        </a>
    </div>

    <!-- Info Box -->
    <div class="rounded-2xl border border-blue-100 bg-blue-50/50 p-5 dark:border-blue-900/20 dark:bg-blue-950/10">
        <div class="flex gap-3">
            <svg class="h-6 w-6 text-blue-600 dark:text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <p class="text-xs text-blue-800 dark:text-blue-300 leading-relaxed">
                <strong>Panduan Operator:</strong> Buka tugas perakitan di bawah, klik <strong>"Mulai Perakitan"</strong> saat Anda memulai pengerjaan fisik di lapangan. Setelah pengerjaan selesai, klik <strong>"Selesaikan Perakitan"</strong> dan masukkan jumlah kuantitas unit yang berhasil dirakit. Gunakan menu <strong>Scan QR</strong> untuk memindai lembar kerja cetak secara instan.
            </p>
        </div>
    </div>

    <!-- Table of Work Orders -->
    <div class="rounded-2xl border border-gray-200 bg-white shadow-sm dark:border-gray-800 dark:bg-gray-900 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-gray-500 dark:text-gray-400">
                <thead class="bg-gray-50 text-xs font-semibold uppercase text-gray-700 dark:bg-gray-800 dark:text-gray-300">
                    <tr>
                        <th class="px-6 py-4">Nomor AWO</th>
                        <th class="px-6 py-4">Formula Unit</th>
                        <th class="px-6 py-4">Kuantitas Rencana</th>
                        <th class="px-6 py-4">Tanggal Rencana</th>
                        <th class="px-6 py-4">Status Kerja</th>
                        <th class="px-6 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
                    @forelse($myWorkOrders as $wo)
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/40">
                        <td class="px-6 py-4 font-mono text-xs font-bold text-gray-900 dark:text-white">
                            {{ $wo->document_number }}
                        </td>
                        <td class="px-6 py-4">
                            <div class="text-sm font-semibold text-gray-900 dark:text-white">{{ $wo->bom->name }}</div>
                            <div class="text-xs text-gray-400 font-mono">BOM Code: {{ $wo->bom->code }}</div>
                        </td>
                        <td class="px-6 py-4 font-semibold text-gray-900 dark:text-white text-sm">
                            {{ number_format($wo->planned_quantity, 2) }} {{ $wo->bom->product_unit }}
                        </td>
                        <td class="px-6 py-4 text-xs font-semibold text-gray-600 dark:text-gray-400">
                            {{ $wo->planned_date->format('d/m/Y') }}
                        </td>
                        <td class="px-6 py-4">
                            <span class="inline-flex rounded-full px-2.5 py-1 text-[10px] font-bold border {{ 
                                $wo->status === 'completed' ? 'bg-emerald-50 text-emerald-700 border-emerald-250' : (
                                $wo->status === 'in_progress' ? 'bg-blue-50 text-blue-700 border-blue-250' : 'bg-indigo-50 text-indigo-700 border-indigo-250'
                            ) }}">
                                {{ $wo->status === 'approved' ? 'READY TO START' : strtoupper(str_replace('_', ' ', $wo->status)) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <a href="{{ route('operator.assembly.show', $wo->id) }}" class="rounded-lg bg-gray-50 border border-gray-300 px-3 py-1.5 text-xs font-semibold text-gray-700 dark:bg-gray-800 dark:text-gray-350 dark:border-gray-750 hover:bg-gray-100 transition">
                                Buka Lembar Kerja
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center text-gray-400">Tidak ada tugas perakitan aktif untuk Anda saat ini.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($myWorkOrders->hasPages())
        <div class="border-t border-gray-200 dark:border-gray-800 px-6 py-4">
            {{ $myWorkOrders->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
