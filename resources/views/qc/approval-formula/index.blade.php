@extends('layouts.app')

@section('title', 'QC Approval Formula')

@section('breadcrumb')
<li class="inline-flex items-center">
    <svg class="h-6 w-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/></svg>
    <a href="{{ route('qc.approval-formula.index') }}" class="ml-1 text-sm font-medium text-gray-700 hover:text-indigo-600 dark:text-gray-400 dark:hover:text-white md:ml-2">Approval Formula</a>
</li>
@endsection

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-bold tracking-tight text-gray-900 dark:text-white">Approval Formula Resep</h1>
        <p class="text-sm text-gray-500 dark:text-gray-400">Verifikasi standardisasi formula resep produk rakitan, bahan pembangun, dan takaran rasio bahan.</p>
    </div>

    <!-- Filter Tab/Buttons -->
    <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-800 dark:bg-gray-900 flex flex-wrap gap-2 items-center justify-between">
        <div class="flex items-center gap-2">
            <a href="{{ route('qc.approval-formula.index') }}" class="rounded-xl px-4 py-2 text-xs font-semibold {{ !request('status') ? 'bg-indigo-600 text-white' : 'bg-gray-50 text-gray-600 dark:bg-gray-800 dark:text-gray-300 hover:bg-gray-100' }} transition">
                Semua
            </a>
            <a href="{{ route('qc.approval-formula.index', ['status' => 'draft']) }}" class="rounded-xl px-4 py-2 text-xs font-semibold {{ request('status') === 'draft' ? 'bg-amber-500 text-white' : 'bg-gray-50 text-gray-600 dark:bg-gray-800 dark:text-gray-300 hover:bg-gray-100' }} transition">
                Draft (Pending)
            </a>
            <a href="{{ route('qc.approval-formula.index', ['status' => 'approved']) }}" class="rounded-xl px-4 py-2 text-xs font-semibold {{ request('status') === 'approved' ? 'bg-emerald-600 text-white' : 'bg-gray-50 text-gray-600 dark:bg-gray-800 dark:text-gray-300 hover:bg-gray-100' }} transition">
                Disetujui
            </a>
            <a href="{{ route('qc.approval-formula.index', ['status' => 'rejected']) }}" class="rounded-xl px-4 py-2 text-xs font-semibold {{ request('status') === 'rejected' ? 'bg-red-600 text-white' : 'bg-gray-50 text-gray-600 dark:bg-gray-800 dark:text-gray-300 hover:bg-gray-100' }} transition">
                Ditolak
            </a>
        </div>
    </div>

    <!-- Table -->
    <div class="rounded-2xl border border-gray-200 bg-white shadow-sm dark:border-gray-800 dark:bg-gray-900 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-gray-500 dark:text-gray-400">
                <thead class="bg-gray-50 text-xs font-semibold uppercase text-gray-700 dark:bg-gray-800 dark:text-gray-300">
                    <tr>
                        <th class="px-6 py-4">Kode Formula</th>
                        <th class="px-6 py-4">Nama Formula</th>
                        <th class="px-6 py-4">Deskripsi</th>
                        <th class="px-6 py-4">Jumlah Bahan</th>
                        <th class="px-6 py-4">Pembuat (Engineer)</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
                    @forelse($formulas as $formula)
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/40">
                        <td class="px-6 py-4 font-mono text-xs font-semibold text-gray-900 dark:text-white">
                            {{ $formula->code }}
                        </td>
                        <td class="px-6 py-4">
                            <div class="text-sm font-semibold text-gray-900 dark:text-white">{{ $formula->name }}</div>
                        </td>
                        <td class="px-6 py-4 text-xs">
                            {{ $formula->description ?? '-' }}
                        </td>
                        <td class="px-6 py-4 font-semibold text-gray-900 dark:text-white text-xs">
                            {{ $formula->items->count() }} Bahan
                        </td>
                        <td class="px-6 py-4 text-sm">
                            {{ $formula->creator->name ?? 'System' }}
                        </td>
                        <td class="px-6 py-4">
                            <span class="inline-flex rounded-full px-2.5 py-1 text-[10px] font-bold border {{ 
                                $formula->status === 'approved' ? 'bg-emerald-50 text-emerald-700 border-emerald-200 dark:bg-emerald-950/40' : (
                                $formula->status === 'rejected' ? 'bg-red-50 text-red-700 border-red-200 dark:bg-red-950/40' : (
                                $formula->status === 'draft' ? 'bg-amber-50 text-amber-700 border-amber-200 dark:bg-amber-950/40' : 'bg-blue-50 text-blue-700 border-blue-200 dark:bg-blue-950/40'
                            )) }}">
                                {{ $formula->status === 'draft' ? 'PENDING' : strtoupper($formula->status) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <a href="{{ route('qc.approval-formula.show', $formula->id) }}" class="inline-block whitespace-nowrap rounded-lg border border-gray-300 px-3 py-1.5 text-xs font-semibold text-gray-750 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-800 transition">
                                {{ $formula->status === 'draft' ? 'Proses Approval' : 'Buka Detail' }}
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-6 py-12 text-center text-gray-400">Tidak ada data Formula Resep ditemukan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($formulas->hasPages())
        <div class="border-t border-gray-200 dark:border-gray-800 px-6 py-4">
            {{ $formulas->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
