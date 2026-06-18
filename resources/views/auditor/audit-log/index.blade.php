@extends('layouts.app')

@section('title', 'Audit Log')

@section('breadcrumb')
<li class="inline-flex items-center">
    <svg class="h-6 w-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/></svg>
    <a href="{{ route('auditor.audit-log.index') }}" class="ml-1 text-sm font-medium text-gray-700 hover:text-indigo-600 dark:text-gray-400 dark:hover:text-white md:ml-2">Audit Log</a>
</li>
@endsection

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-bold tracking-tight text-gray-900 dark:text-white">Audit Log System</h1>
        <p class="text-sm text-gray-500 dark:text-gray-400">Jurnal aktivitas transaksional yang merekam tindakan pengguna, otorisasi QC, dan manipulasi inventaris secara real-time.</p>
    </div>

    <!-- Search/Filter Panel -->
    <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-800 dark:bg-gray-900">
        <form action="{{ route('auditor.audit-log.index') }}" method="GET" class="grid grid-cols-1 gap-4 sm:grid-cols-4">
            <div>
                <label for="search" class="block text-xs font-semibold text-gray-700 dark:text-gray-300">Deskripsi/Cari</label>
                <input type="text" name="search" id="search" value="{{ request('search') }}" placeholder="Cari aksi..." 
                    class="mt-1 block w-full rounded-xl border-gray-300 bg-gray-50 dark:bg-gray-850 dark:border-gray-700 text-gray-900 dark:text-white px-3 py-2 text-xs focus:border-indigo-500 focus:ring-indigo-500">
            </div>
            <div>
                <label for="subject_type" class="block text-xs font-semibold text-gray-700 dark:text-gray-300">Tipe Model</label>
                <input type="text" name="subject_type" id="subject_type" value="{{ request('subject_type') }}" placeholder="Contoh: AssemblyWorkOrder..." 
                    class="mt-1 block w-full rounded-xl border-gray-300 bg-gray-50 dark:bg-gray-850 dark:border-gray-700 text-gray-900 dark:text-white px-3 py-2 text-xs focus:border-indigo-500 focus:ring-indigo-500 font-mono">
            </div>
            <div>
                <label for="date_from" class="block text-xs font-semibold text-gray-700 dark:text-gray-300">Dari Tanggal</label>
                <input type="date" name="date_from" id="date_from" value="{{ request('date_from') }}" 
                    class="mt-1 block w-full rounded-xl border-gray-300 bg-gray-50 dark:bg-gray-850 dark:border-gray-700 text-gray-900 dark:text-white px-3 py-2 text-xs focus:border-indigo-500 focus:ring-indigo-500">
            </div>
            <div class="flex items-end gap-2">
                <div class="flex-1">
                    <label for="date_to" class="block text-xs font-semibold text-gray-700 dark:text-gray-300">Hingga Tanggal</label>
                    <input type="date" name="date_to" id="date_to" value="{{ request('date_to') }}" 
                        class="mt-1 block w-full rounded-xl border-gray-300 bg-gray-50 dark:bg-gray-850 dark:border-gray-700 text-gray-900 dark:text-white px-3 py-2 text-xs focus:border-indigo-500 focus:ring-indigo-500">
                </div>
                <button type="submit" class="rounded-xl bg-gray-900 px-4 py-2 text-xs font-semibold text-white hover:bg-gray-800 dark:bg-slate-800 dark:hover:bg-slate-700 transition h-[34px]">
                    Filter
                </button>
            </div>
        </form>
    </div>

    <!-- Table -->
    <div class="rounded-2xl border border-gray-200 bg-white shadow-sm dark:border-gray-800 dark:bg-gray-900 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-gray-500 dark:text-gray-400">
                <thead class="bg-gray-50 text-xs font-semibold uppercase text-gray-700 dark:bg-gray-800 dark:text-gray-300">
                    <tr>
                        <th class="px-6 py-4">Waktu</th>
                        <th class="px-6 py-4">Pengguna (Causer)</th>
                        <th class="px-6 py-4">Aktivitas (Log)</th>
                        <th class="px-6 py-4">Model Terkait</th>
                        <th class="px-6 py-4">ID Terkait</th>
                        <th class="px-6 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
                    @forelse($activities as $act)
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/40">
                        <td class="px-6 py-4 text-xs font-semibold text-gray-650 dark:text-gray-400">
                            {{ $act->created_at->format('d/m/Y H:i:s') }}
                        </td>
                        <td class="px-6 py-4">
                            <div class="text-sm font-semibold text-gray-900 dark:text-white">{{ $act->causer->name ?? 'System' }}</div>
                            <div class="text-[10px] text-gray-400 capitalize">{{ $act->causer ? $act->causer->getRoleNames()->first() : 'System Action' }}</div>
                        </td>
                        <td class="px-6 py-4 text-sm font-medium text-gray-850 dark:text-gray-200">
                            {{ $act->description }}
                        </td>
                        <td class="px-6 py-4 text-xs font-mono text-gray-600 dark:text-gray-400">
                            {{ class_basename($act->subject_type) }}
                        </td>
                        <td class="px-6 py-4 font-mono text-xs text-gray-900 dark:text-white">
                            {{ $act->subject_id }}
                        </td>
                        <td class="px-6 py-4 text-right">
                            <a href="{{ route('auditor.audit-log.show', $act->id) }}" class="rounded-lg border border-gray-300 px-3 py-1.5 text-xs font-semibold text-gray-750 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-800 transition">
                                Lihat Detail
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center text-gray-400">Tidak ada riwayat audit log aktivitas.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($activities->hasPages())
        <div class="border-t border-gray-200 dark:border-gray-800 px-6 py-4">
            {{ $activities->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
