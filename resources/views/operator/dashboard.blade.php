@extends('layouts.app')

@section('title', 'Dashboard Operator')

@section('content')
<div class="space-y-8">
    <!-- Header Section -->
    <div class="flex flex-col gap-2 md:flex-row md:items-center md:justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-gray-900 dark:text-white sm:text-3xl">Dashboard Operator Lapangan</h1>
            <p class="text-sm text-gray-500 dark:text-gray-400">Kelola pekerjaan perakitan aktif, verifikasi material via QR, dan kembalikan sisa material.</p>
        </div>
    </div>

    <!-- Quick Operations -->
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
        <a href="{{ route('operator.scan-qr.index') }}" class="flex items-center gap-4 rounded-2xl border border-indigo-200 bg-indigo-50/50 p-6 text-indigo-700 hover:bg-indigo-50 transition dark:border-indigo-900/30 dark:bg-indigo-950/20 dark:text-indigo-400 dark:hover:bg-indigo-900/20 shadow-sm">
            <div class="rounded-xl bg-indigo-600 p-3 text-white">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h.01M16 20h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <div>
                <h4 class="font-bold">Scan QR Code Material</h4>
                <p class="text-xs text-indigo-600/80 dark:text-indigo-400/80">Scan kode QR untuk memverifikasi material di lapangan.</p>
            </div>
        </a>

        <a href="{{ route('operator.return-material.create') }}" class="flex items-center gap-4 rounded-2xl border border-amber-200 bg-amber-50/50 p-6 text-amber-700 hover:bg-amber-50 transition dark:border-amber-900/30 dark:bg-amber-950/20 dark:text-amber-400 dark:hover:bg-amber-900/20 shadow-sm">
            <div class="rounded-xl bg-amber-500 p-3 text-white">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 15v-1a4 4 0 00-4-4H8m0 0l3 3m-3-3l3-3m9 14V5a2 2 0 00-2-2H6a2 2 0 00-2 2v16" />
                </svg>
            </div>
            <div>
                <h4 class="font-bold">Pengembalian Material (Return)</h4>
                <p class="text-xs text-amber-600/80 dark:text-amber-400/80">Formulir pengembalian sisa material yang tidak terpakai ke gudang.</p>
            </div>
        </a>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <!-- Stat Card 1 -->
        <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-800 dark:bg-gray-900">
            <div class="flex items-center gap-4">
                <div class="rounded-xl bg-blue-50 p-3 text-blue-600 dark:bg-blue-950/50 dark:text-blue-400">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                    </svg>
                </div>
                <div>
                    <p class="text-xs font-medium text-gray-500 dark:text-gray-400">Pekerjaan Saya</p>
                    <h4 class="text-2xl font-bold text-gray-900 dark:text-white">{{ $stats['my_awo'] }}</h4>
                </div>
            </div>
        </div>

        <!-- Stat Card 2 -->
        <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-800 dark:bg-gray-900">
            <div class="flex items-center gap-4">
                <div class="rounded-xl bg-amber-50 p-3 text-amber-600 dark:bg-amber-950/50 dark:text-amber-400">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <div>
                    <p class="text-xs font-medium text-gray-500 dark:text-gray-400">Sedang Perakitan</p>
                    <h4 class="text-2xl font-bold text-gray-900 dark:text-white">{{ $stats['in_progress'] }}</h4>
                </div>
            </div>
        </div>

        <!-- Stat Card 3 -->
        <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-800 dark:bg-gray-900">
            <div class="flex items-center gap-4">
                <div class="rounded-xl bg-emerald-50 p-3 text-emerald-600 dark:bg-emerald-950/50 dark:text-emerald-400">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <div>
                    <p class="text-xs font-medium text-gray-500 dark:text-gray-400">Selesai Hari Ini</p>
                    <h4 class="text-2xl font-bold text-gray-900 dark:text-white">{{ $stats['completed_today'] }}</h4>
                </div>
            </div>
        </div>

        <!-- Stat Card 4 -->
        <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-800 dark:bg-gray-900">
            <div class="flex items-center gap-4">
                <div class="rounded-xl bg-purple-50 p-3 text-purple-600 dark:bg-purple-950/50 dark:text-purple-400">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                </div>
                <div>
                    <p class="text-xs font-medium text-gray-500 dark:text-gray-400">WO Siap Diambil</p>
                    <h4 class="text-2xl font-bold text-gray-900 dark:text-white">{{ $stats['available_awo'] }}</h4>
                </div>
            </div>
        </div>
    </div>

    <!-- Active Tasks Table -->
    <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-800 dark:bg-gray-900">
        <div class="mb-4 flex items-center justify-between">
            <h3 class="text-lg font-bold text-gray-900 dark:text-white">Pekerjaan Perakitan Anda (AWO Aktif)</h3>
            <a href="{{ route('operator.assembly.index') }}" class="text-xs font-semibold text-indigo-600 dark:text-indigo-400 hover:underline">Semua Tugas</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-gray-500 dark:text-gray-400">
                <thead class="bg-gray-50 text-xs font-semibold uppercase text-gray-700 dark:bg-gray-800 dark:text-gray-300">
                    <tr>
                        <th class="px-4 py-3">No. WO</th>
                        <th class="px-4 py-3">BOM / Unit Perakitan</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                    @forelse($myWorkOrders as $awo)
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/40">
                        <td class="px-4 py-3 font-semibold text-gray-900 dark:text-white">{{ $awo->wo_number }}</td>
                        <td class="px-4 py-3">{{ $awo->bom->name ?? 'N/A' }}</td>
                        <td class="px-4 py-3">
                            <span class="inline-flex rounded-full px-2 py-0.5 text-xs font-medium bg-amber-100 text-amber-800 dark:bg-amber-900/30 dark:text-amber-400">
                                Perakitan: {{ ucfirst(str_replace('_', ' ', $awo->status)) }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('operator.assembly.show', $awo->id) }}" class="rounded-lg bg-indigo-50 px-2.5 py-1.5 text-xs font-semibold text-indigo-600 hover:bg-indigo-100 transition dark:bg-indigo-950/40 dark:text-indigo-400 dark:hover:bg-indigo-900/30">
                                Buka Lembar Kerja
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-4 py-8 text-center text-gray-400">Anda tidak memiliki tugas perakitan aktif. Buka "Semua Tugas" untuk mengambil pekerjaan yang tersedia.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
