@extends('layouts.app')

@section('title', 'Detail BOM')

@section('breadcrumb')
<li class="inline-flex items-center">
    <svg class="h-6 w-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/></svg>
    <a href="{{ route('engineer.bom.index') }}" class="ml-1 text-sm font-medium text-gray-700 hover:text-indigo-600 dark:text-gray-400 dark:hover:text-white md:ml-2">BOM</a>
</li>
<li class="inline-flex items-center">
    <svg class="h-6 w-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/></svg>
    <span class="ml-1 text-sm font-medium text-gray-500 dark:text-gray-400 md:ml-2">Detail</span>
</li>
@endsection

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-gray-900 dark:text-white">BOM: {{ $bom->name }}</h1>
            <p class="text-sm text-gray-500 dark:text-gray-400">Kode: <span class="font-mono">{{ $bom->code }}</span> | Versi: <span class="font-semibold">v{{ $bom->version }}</span></p>
        </div>
        <a href="{{ route('engineer.bom.index') }}" class="rounded-xl border border-gray-300 bg-white px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50 dark:bg-gray-900 dark:text-gray-300 dark:border-gray-800 transition">
            Kembali
        </a>
    </div>

    <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
        <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-800 dark:bg-gray-900 space-y-3">
            <h3 class="text-sm font-bold text-gray-900 dark:text-white uppercase tracking-wider">Hasil Perakitan (Target)</h3>
            <div class="text-sm text-gray-600 dark:text-gray-400">
                <div class="flex justify-between py-1"><span class="font-medium text-gray-500">Nama Produk:</span> <span class="font-semibold text-gray-900 dark:text-white">{{ $bom->product_name }}</span></div>
                <div class="flex justify-between py-1"><span class="font-medium text-gray-500">Target Hasil:</span> <span class="font-bold text-indigo-600">{{ number_format($bom->product_quantity, 2) }} {{ $bom->product_unit }}</span></div>
                <div class="flex justify-between py-1"><span class="font-medium text-gray-500">Status BOM:</span> 
                    <span class="inline-flex rounded-full px-2 py-0.5 text-xs font-semibold {{ $bom->status === 'active' ? 'bg-emerald-50 text-emerald-700' : 'bg-gray-50 text-gray-700' }} border">
                        {{ ucfirst($bom->status) }}
                    </span>
                </div>
            </div>
        </div>

        <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-800 dark:bg-gray-900 space-y-3">
            <h3 class="text-sm font-bold text-gray-900 dark:text-white uppercase tracking-wider">Dokumen & Rancang</h3>
            <div class="text-sm text-gray-600 dark:text-gray-400">
                <div class="flex justify-between py-1"><span class="font-medium text-gray-500">Dibuat Oleh:</span> <span>{{ $bom->creator->name ?? '-' }}</span></div>
                <div class="flex justify-between py-1"><span class="font-medium text-gray-500">Keterangan:</span> <span>{{ $bom->description ?? '-' }}</span></div>
            </div>
        </div>
    </div>

    <!-- Components Table -->
    <div class="rounded-2xl border border-gray-200 bg-white shadow-sm dark:border-gray-800 dark:bg-gray-900 overflow-hidden">
        <div class="px-6 py-4 bg-gray-50 dark:bg-gray-800 border-b border-gray-200/50">
            <h3 class="text-sm font-bold text-gray-900 dark:text-white uppercase tracking-wider">Komponen Penyusun (BOM Items)</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-gray-500 dark:text-gray-400">
                <thead class="bg-gray-50 text-xs font-semibold uppercase text-gray-700 dark:bg-gray-800 dark:text-gray-300">
                    <tr>
                        <th class="px-6 py-3">Material</th>
                        <th class="px-6 py-3">Kode Material</th>
                        <th class="px-6 py-3">Jumlah Kebutuhan</th>
                        <th class="px-6 py-3">Satuan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
                    @foreach($bom->items as $item)
                    <tr>
                        <td class="px-6 py-4 font-semibold text-gray-900 dark:text-white">
                            {{ $item->material->name ?? 'N/A' }}
                        </td>
                        <td class="px-6 py-4 font-mono text-xs text-gray-500 dark:text-gray-400">
                            {{ $item->material->code ?? 'N/A' }}
                        </td>
                        <td class="px-6 py-4 font-semibold text-indigo-600 dark:text-indigo-400">
                            {{ number_format($item->quantity, 4) }}
                        </td>
                        <td class="px-6 py-4 text-xs font-semibold uppercase text-gray-500">
                            {{ $item->unit }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
