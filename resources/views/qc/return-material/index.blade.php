@extends('layouts.app')

@section('title', 'QC Approval Return Material')

@section('breadcrumb')
<li class="inline-flex items-center">
    <svg class="h-6 w-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/></svg>
    <a href="{{ route('qc.return-material.index') }}" class="ml-1 text-sm font-medium text-gray-700 hover:text-indigo-600 dark:text-gray-400 dark:hover:text-white md:ml-2">Return Material</a>
</li>
@endsection

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-bold tracking-tight text-gray-900 dark:text-white">Approval Pengembalian Material</h1>
        <p class="text-sm text-gray-500 dark:text-gray-400">Verifikasi material sisa atau cacat yang dikembalikan dari lapangan ke lokasi stok sebelum disetujui masuk kembali ke inventaris.</p>
    </div>

    <!-- Table -->
    <div class="rounded-2xl border border-gray-200 bg-white shadow-sm dark:border-gray-800 dark:bg-gray-900 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-gray-500 dark:text-gray-400">
                <thead class="bg-gray-50 text-xs font-semibold uppercase text-gray-700 dark:bg-gray-800 dark:text-gray-300">
                    <tr>
                        <th class="px-6 py-4">Nomor Return</th>
                        <th class="px-6 py-4">No. AWO Terkait</th>
                        <th class="px-6 py-4">Tanggal Pengembalian</th>
                        <th class="px-6 py-4">Alasan</th>
                        <th class="px-6 py-4">Diajukan Oleh</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
                    @forelse($returns as $ret)
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/40">
                        <td class="px-6 py-4 font-mono text-xs font-bold text-gray-900 dark:text-white">
                            {{ $ret->document_number }}
                        </td>
                        <td class="px-6 py-4 font-mono text-xs text-gray-500">
                            {{ $ret->workOrder->document_number }}
                        </td>
                        <td class="px-6 py-4 text-xs font-semibold text-gray-600 dark:text-gray-400">
                            {{ $ret->return_date->format('d/m/Y') }}
                        </td>
                        <td class="px-6 py-4 text-sm max-w-xs truncate text-gray-700 dark:text-gray-300">
                            {{ $ret->reason }}
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-700 dark:text-gray-300">
                            {{ $ret->creator->name ?? 'Operator' }}
                        </td>
                        <td class="px-6 py-4">
                            <span class="inline-flex rounded-full px-2.5 py-1 text-[10px] font-bold border {{ 
                                $ret->status === 'approved' ? 'bg-emerald-50 text-emerald-700 border-emerald-200 dark:bg-emerald-950/40' : (
                                $ret->status === 'rejected' ? 'bg-red-50 text-red-700 border-red-200 dark:bg-red-950/40' : (
                                $ret->status === 'draft' ? 'bg-amber-50 text-amber-700 border-amber-200 dark:bg-amber-950/40' : 'bg-blue-50 text-blue-700 border-blue-200 dark:bg-blue-950/40'
                            )) }}">
                                {{ $ret->status === 'draft' ? 'PENDING' : strtoupper($ret->status) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <a href="{{ route('qc.return-material.show', $ret->id) }}" class="inline-block whitespace-nowrap rounded-lg border border-gray-300 px-3 py-1.5 text-xs font-semibold text-gray-750 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-800 transition">
                                {{ $ret->status === 'draft' ? 'Proses Return' : 'Buka Detail' }}
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-6 py-12 text-center text-gray-400">Tidak ada pengajuan return material ditemukan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($returns->hasPages())
        <div class="border-t border-gray-200 dark:border-gray-800 px-6 py-4">
            {{ $returns->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
