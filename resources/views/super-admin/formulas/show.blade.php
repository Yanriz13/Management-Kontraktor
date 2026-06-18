@extends('layouts.app')

@section('title', 'Detail Formula')

@section('breadcrumb')
<li class="inline-flex items-center">
    <svg class="h-6 w-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/></svg>
    <a href="{{ route('super-admin.formulas.index') }}" class="ml-1 text-sm font-medium text-gray-700 hover:text-indigo-600 dark:text-gray-400 dark:hover:text-white md:ml-2">Formula</a>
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
            <h1 class="text-2xl font-bold tracking-tight text-gray-900 dark:text-white">Detail Formula: {{ $formula->name }}</h1>
            <p class="text-sm text-gray-500 dark:text-gray-400">Kode Formula: <span class="font-mono">{{ $formula->code }}</span></p>
        </div>
        <a href="{{ route('super-admin.formulas.index') }}" class="rounded-xl border border-gray-300 bg-white px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50 dark:bg-gray-900 dark:text-gray-300 dark:border-gray-800 transition">
            Kembali
        </a>
    </div>

    <!-- Metadata Details -->
    <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
        <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-800 dark:bg-gray-900 space-y-3">
            <h3 class="text-sm font-bold text-gray-900 dark:text-white uppercase tracking-wider">Informasi Dasar</h3>
            <div class="text-sm text-gray-600 dark:text-gray-400">
                <div class="flex justify-between py-1"><span class="font-medium text-gray-500">Nama:</span> <span>{{ $formula->name }}</span></div>
                <div class="flex justify-between py-1"><span class="font-medium text-gray-500">Kode:</span> <span class="font-mono">{{ $formula->code }}</span></div>
                <div class="flex justify-between py-1"><span class="font-medium text-gray-500">Status:</span> <span>{{ ucfirst($formula->status) }}</span></div>
                <div class="flex justify-between py-1"><span class="font-medium text-gray-500">Pembuat:</span> <span>{{ $formula->creator->name ?? '-' }}</span></div>
            </div>
        </div>

        <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-800 dark:bg-gray-900">
            <h3 class="text-sm font-bold text-gray-900 dark:text-white uppercase tracking-wider mb-2">Deskripsi</h3>
            <p class="text-sm text-gray-600 dark:text-gray-400">{{ $formula->description ?? 'Tidak ada deskripsi.' }}</p>
        </div>
    </div>

    <!-- Ingredients Table -->
    <div class="rounded-2xl border border-gray-200 bg-white shadow-sm dark:border-gray-800 dark:bg-gray-900 overflow-hidden">
        <div class="px-6 py-4 bg-gray-50 dark:bg-gray-800 border-b border-gray-250">
            <h3 class="text-sm font-bold text-gray-900 dark:text-white uppercase tracking-wider">Komposisi / Item Formula</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-gray-500 dark:text-gray-400">
                <thead class="bg-gray-50 text-xs font-semibold uppercase text-gray-700 dark:bg-gray-800 dark:text-gray-300">
                    <tr>
                        <th class="px-6 py-3">Material</th>
                        <th class="px-6 py-3">Kode Material</th>
                        <th class="px-6 py-3">Kebutuhan</th>
                        <th class="px-6 py-3">Satuan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
                    @foreach($formula->items as $item)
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
