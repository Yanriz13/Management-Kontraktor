@extends('layouts.app')

@section('title', 'Detail Pengeluaran')

@section('breadcrumb')
<li class="inline-flex items-center">
    <svg class="h-6 w-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/></svg>
    <a href="{{ route('gudang.material-keluar.index') }}" class="ml-1 text-sm font-medium text-gray-700 hover:text-indigo-600 dark:text-gray-400 dark:hover:text-white md:ml-2">Material Keluar</a>
</li>
<li class="inline-flex items-center">
    <svg class="h-6 w-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/></svg>
    <span class="ml-1 text-sm font-medium text-gray-500 dark:text-gray-400 md:ml-2">Detail</span>
</li>
@endsection

@section('content')
<div class="max-w-5xl mx-auto space-y-6">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-gray-900 dark:text-white">Pengeluaran: {{ $materialIssue->document_number }}</h1>
            <p class="text-sm text-gray-500 dark:text-gray-400">Rincian tanda pengeluaran material dari gudang.</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('gudang.material-keluar.index') }}" class="rounded-xl border border-gray-300 bg-white px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50 dark:bg-gray-900 dark:text-gray-300 dark:border-gray-800 transition">
                Kembali
            </a>
            @if($materialIssue->status === 'draft')
                <form action="{{ route('gudang.material-keluar.confirm', $materialIssue->id) }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="rounded-xl bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-500 shadow transition">
                        Konfirmasi Pengeluaran (Potong Stok)
                    </button>
                </form>
            @endif
        </div>
    </div>

    <!-- Metadata Details -->
    <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
        <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-800 dark:bg-gray-900 space-y-2">
            <h3 class="text-sm font-bold text-gray-900 dark:text-white uppercase tracking-wider mb-2">Informasi Pengeluaran</h3>
            <div class="text-sm text-gray-600 dark:text-gray-400 space-y-1">
                <div class="flex justify-between"><span class="font-medium text-gray-500">Nomor Dokumen:</span> <span class="font-mono font-semibold">{{ $materialIssue->document_number }}</span></div>
                <div class="flex justify-between"><span class="font-medium text-gray-500">No. Ref / WO:</span> <span>{{ $materialIssue->reference_number ?? '-' }}</span></div>
                <div class="flex justify-between"><span class="font-medium text-gray-500">Tanggal Keluar:</span> <span>{{ $materialIssue->issue_date->format('d/m/Y') }}</span></div>
                <div class="flex justify-between"><span class="font-medium text-gray-500">Tipe / Tujuan:</span> <span class="font-semibold">{{ ucfirst($materialIssue->type) }}</span></div>
            </div>
        </div>

        <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-800 dark:bg-gray-900 space-y-2">
            <h3 class="text-sm font-bold text-gray-900 dark:text-white uppercase tracking-wider mb-2">Status & Audit</h3>
            <div class="text-sm text-gray-600 dark:text-gray-400 space-y-1">
                <div class="flex justify-between"><span class="font-medium text-gray-500">Status Dokumen:</span> 
                    <span class="inline-flex rounded-full px-2 py-0.5 text-xs font-semibold {{ $materialIssue->status === 'confirmed' ? 'bg-emerald-50 text-emerald-700' : 'bg-gray-50 text-gray-700' }} border">
                        {{ ucfirst($materialIssue->status) }}
                    </span>
                </div>
                <div class="flex justify-between"><span class="font-medium text-gray-500">Dibuat Oleh:</span> <span>{{ $materialIssue->creator->name ?? '-' }}</span></div>
                @if($materialIssue->confirmedBy)
                    <div class="flex justify-between"><span class="font-medium text-gray-500">Dikonfirmasi Oleh:</span> <span>{{ $materialIssue->confirmedBy->name }}</span></div>
                    <div class="flex justify-between"><span class="font-medium text-gray-500">Waktu Konfirmasi:</span> <span>{{ $materialIssue->confirmed_at->format('d/m/Y H:i') }}</span></div>
                @endif
            </div>
        </div>
    </div>

    <!-- Items Table -->
    <div class="rounded-2xl border border-gray-200 bg-white shadow-sm dark:border-gray-800 dark:bg-gray-900 overflow-hidden">
        <div class="px-6 py-4 bg-gray-50 dark:bg-gray-800 border-b border-gray-200/50">
            <h3 class="text-sm font-bold text-gray-900 dark:text-white uppercase tracking-wider">Daftar Item Dikeluarkan</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-gray-500 dark:text-gray-400">
                <thead class="bg-gray-50 text-xs font-semibold uppercase text-gray-700 dark:bg-gray-800 dark:text-gray-300">
                    <tr>
                        <th class="px-6 py-3">Material</th>
                        <th class="px-6 py-3">Gudang Asal</th>
                        <th class="px-6 py-3">Kuantitas</th>
                        <th class="px-6 py-3">Unit</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
                    @foreach($materialIssue->items as $item)
                    <tr>
                        <td class="px-6 py-4">
                            <div class="font-semibold text-gray-900 dark:text-white">{{ $item->material->name ?? 'N/A' }}</div>
                            <div class="text-xs font-mono text-gray-400">{{ $item->material->code ?? 'N/A' }}</div>
                        </td>
                        <td class="px-6 py-4 font-semibold">
                            {{ $item->location->name ?? 'N/A' }} ({{ $item->location->code ?? 'N/A' }})
                        </td>
                        <td class="px-6 py-4 font-bold text-red-650 dark:text-red-400">
                            {{ number_format($item->quantity, 4) }}
                        </td>
                        <td class="px-6 py-4 text-xs font-semibold uppercase text-gray-500">
                            {{ $item->material->unit ?? '-' }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
