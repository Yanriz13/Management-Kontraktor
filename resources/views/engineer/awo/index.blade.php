@extends('layouts.app')

@section('title', 'Assembly Work Order')

@section('breadcrumb')
<li class="inline-flex items-center">
    <svg class="h-6 w-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/></svg>
    <a href="{{ route('engineer.awo.index') }}" class="ml-1 text-sm font-medium text-gray-700 hover:text-indigo-600 dark:text-gray-400 dark:hover:text-white md:ml-2">AWO</a>
</li>
@endsection

@section('content')
<div class="space-y-6">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-gray-900 dark:text-white">Assembly Work Order (AWO)</h1>
            <p class="text-sm text-gray-500 dark:text-gray-400">Terbitkan perintah kerja perakitan unit modular lapangan.</p>
        </div>
        <a href="{{ route('engineer.awo.create') }}" class="inline-flex items-center gap-2 rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow hover:bg-indigo-500 transition">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Buat AWO Baru
        </a>
    </div>

    <!-- Table -->
    <div class="rounded-2xl border border-gray-200 bg-white shadow-sm dark:border-gray-800 dark:bg-gray-900 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-gray-500 dark:text-gray-400">
                <thead class="bg-gray-50 text-xs font-semibold uppercase text-gray-700 dark:bg-gray-800 dark:text-gray-300">
                    <tr>
                        <th class="px-6 py-4">Nomor WO</th>
                        <th class="px-6 py-4">BOM Acuan</th>
                        <th class="px-6 py-4">Rencana Kuantitas</th>
                        <th class="px-6 py-4">Tanggal Rencana</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
                    @forelse($workOrders as $awo)
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/40">
                        <td class="px-6 py-4 font-mono text-xs text-gray-900 dark:text-white font-semibold">
                            {{ $awo->wo_number }}
                        </td>
                        <td class="px-6 py-4">
                            <div class="text-sm font-semibold text-gray-900 dark:text-white">{{ $awo->bom->name ?? 'N/A' }}</div>
                            <div class="text-xs text-gray-400">Versi BOM: v{{ $awo->bom->version ?? '-' }}</div>
                        </td>
                        <td class="px-6 py-4 text-sm font-semibold text-gray-900 dark:text-white">
                            {{ number_format($awo->planned_quantity, 2) }} {{ $awo->bom->product_unit ?? 'unit' }}
                        </td>
                        <td class="px-6 py-4 text-xs text-gray-600 dark:text-gray-400">
                            {{ $awo->planned_date->format('d/m/Y') }}
                        </td>
                        <td class="px-6 py-4">
                            @php
                                $colors = [
                                    'draft' => 'bg-gray-100 text-gray-800 dark:bg-gray-800 dark:text-gray-300',
                                    'approved' => 'bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-400',
                                    'in_progress' => 'bg-amber-100 text-amber-800 dark:bg-amber-900/30 dark:text-amber-400',
                                    'completed' => 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/30 dark:text-emerald-400',
                                    'rejected' => 'bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-400'
                                ];
                                $statusColor = $colors[$awo->status] ?? 'bg-gray-100 text-gray-800';
                            @endphp
                            <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold {{ $statusColor }} border">
                                {{ ucfirst($awo->status) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <a href="{{ route('engineer.awo.show', $awo->id) }}" class="rounded-lg border border-gray-300 px-3 py-1.5 text-xs font-semibold text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-800 transition">
                                Buka
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center text-gray-400">Belum ada dokumen Assembly Work Order terbit.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($workOrders->hasPages())
        <div class="border-t border-gray-200 dark:border-gray-800 px-6 py-4">
            {{ $workOrders->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
