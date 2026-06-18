@extends('layouts.app')

@section('title', 'Detail Stock Opname')

@section('breadcrumb')
<li class="inline-flex items-center">
    <svg class="h-6 w-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/></svg>
    <a href="{{ route('gudang.stock-opname.index') }}" class="ml-1 text-sm font-medium text-gray-700 hover:text-indigo-600 dark:text-gray-400 dark:hover:text-white md:ml-2">Stock Opname</a>
</li>
<li class="inline-flex items-center">
    <svg class="h-6 w-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/></svg>
    <span class="ml-1 text-sm font-medium text-gray-500 dark:text-gray-400 md:ml-2">Detail</span>
</li>
@endsection

@section('content')
<div class="max-w-5xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-gray-900 dark:text-white">Opname: {{ $stockOpname->document_number }}</h1>
            <p class="text-sm text-gray-500 dark:text-gray-400">Lokasi Audit: <span class="font-semibold text-indigo-600 dark:text-indigo-400">{{ $stockOpname->location->name ?? 'N/A' }}</span></p>
        </div>
        <a href="{{ route('gudang.stock-opname.index') }}" class="rounded-xl border border-gray-300 bg-white px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50 dark:bg-gray-900 dark:text-gray-300 dark:border-gray-800 transition">
            Kembali
        </a>
    </div>

    <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
        <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-800 dark:bg-gray-900 space-y-2">
            <h3 class="text-sm font-bold text-gray-900 dark:text-white uppercase tracking-wider mb-2">Metadata Audit</h3>
            <div class="text-sm text-gray-600 dark:text-gray-400 space-y-1">
                <div class="flex justify-between"><span class="font-medium text-gray-500">Nomor Dokumen:</span> <span class="font-mono font-semibold">{{ $stockOpname->document_number }}</span></div>
                <div class="flex justify-between"><span class="font-medium text-gray-500">Tanggal Audit:</span> <span>{{ $stockOpname->opname_date->format('d/m/Y') }}</span></div>
                <div class="flex justify-between"><span class="font-medium text-gray-500">Gudang:</span> <span>{{ $stockOpname->location->name ?? '-' }}</span></div>
            </div>
        </div>

        <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-800 dark:bg-gray-900 space-y-2">
            <h3 class="text-sm font-bold text-gray-900 dark:text-white uppercase tracking-wider mb-2">Petugas & Status</h3>
            <div class="text-sm text-gray-600 dark:text-gray-400 space-y-1">
                <div class="flex justify-between"><span class="font-medium text-gray-500">Status Audit:</span> 
                    <span class="inline-flex rounded-full px-2 py-0.5 text-xs font-semibold {{ $stockOpname->status === 'confirmed' ? 'bg-emerald-50 text-emerald-700' : 'bg-gray-50 text-gray-700' }} border">
                        {{ ucfirst($stockOpname->status) }}
                    </span>
                </div>
                <div class="flex justify-between"><span class="font-medium text-gray-500">Dibuat Oleh:</span> <span>{{ $stockOpname->creator->name ?? '-' }}</span></div>
            </div>
        </div>
    </div>

    <!-- Items Table -->
    <div class="rounded-2xl border border-gray-200 bg-white shadow-sm dark:border-gray-800 dark:bg-gray-900 overflow-hidden">
        <div class="px-6 py-4 bg-gray-50 dark:bg-gray-800 border-b border-gray-200/50">
            <h3 class="text-sm font-bold text-gray-900 dark:text-white uppercase tracking-wider">Hasil Pencocokan Stok</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-gray-500 dark:text-gray-400">
                <thead class="bg-gray-50 text-xs font-semibold uppercase text-gray-700 dark:bg-gray-800 dark:text-gray-300">
                    <tr>
                        <th class="px-6 py-3">Material</th>
                        <th class="px-6 py-3">Stok Sistem (A)</th>
                        <th class="px-6 py-3">Stok Fisik (B)</th>
                        <th class="px-6 py-3">Selisih (B - A)</th>
                        <th class="px-6 py-3">Unit</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
                    @forelse($stockOpname->items as $item)
                    <tr>
                        <td class="px-6 py-4">
                            <div class="font-semibold text-gray-900 dark:text-white">{{ $item->material->name ?? 'N/A' }}</div>
                            <div class="text-xs font-mono text-gray-400">{{ $item->material->code ?? 'N/A' }}</div>
                        </td>
                        <td class="px-6 py-4 font-semibold text-gray-900 dark:text-white">
                            {{ number_format($item->system_quantity, 4) }}
                        </td>
                        <td class="px-6 py-4 font-semibold text-indigo-600 dark:text-indigo-400">
                            {{ number_format($item->actual_quantity, 4) }}
                        </td>
                        <td class="px-6 py-4 font-bold {{ $item->difference < 0 ? 'text-red-650 dark:text-red-400' : ($item->difference > 0 ? 'text-emerald-600' : 'text-gray-600') }}">
                            {{ number_format($item->difference, 4) }}
                        </td>
                        <td class="px-6 py-4 text-xs font-semibold uppercase text-gray-500">
                            {{ $item->material->unit ?? '-' }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-8 text-center text-gray-400">Tidak ada material untuk di-opname di lokasi ini.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
