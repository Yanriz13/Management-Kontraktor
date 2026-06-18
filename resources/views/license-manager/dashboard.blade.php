@extends('layouts.app')

@section('title', 'Dashboard License Manager')

@section('content')
<div class="space-y-8">
    <!-- Header Section -->
    <div class="flex flex-col gap-2 md:flex-row md:items-center md:justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-gray-900 dark:text-white sm:text-3xl">Dashboard License Manager</h1>
            <p class="text-sm text-gray-500 dark:text-gray-400">Kelola kunci lisensi aplikasi, monitor aktivasi perangkat, dan status masa berlaku lisensi pelanggan.</p>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <!-- Stat Card 1 -->
        <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-800 dark:bg-gray-900">
            <div class="flex items-center gap-4">
                <div class="rounded-xl bg-blue-50 p-3 text-blue-600 dark:bg-blue-950/50 dark:text-blue-400">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2V9a2 2 0 012-2m10 0a2 2 0 00-2-2M5 7a2 2 0 012-2h6a2 2 0 012 2M7 7h10" />
                    </svg>
                </div>
                <div>
                    <p class="text-xs font-medium text-gray-500 dark:text-gray-400">Total Kunci Lisensi</p>
                    <h4 class="text-2xl font-bold text-gray-900 dark:text-white">{{ $stats['total_licenses'] }}</h4>
                </div>
            </div>
        </div>

        <!-- Stat Card 2 -->
        <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-800 dark:bg-gray-900">
            <div class="flex items-center gap-4">
                <div class="rounded-xl bg-emerald-50 p-3 text-emerald-600 dark:bg-emerald-950/50 dark:text-emerald-400">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <div>
                    <p class="text-xs font-medium text-gray-500 dark:text-gray-400">Lisensi Aktif</p>
                    <h4 class="text-2xl font-bold text-gray-900 dark:text-white">{{ $stats['active_licenses'] }}</h4>
                </div>
            </div>
        </div>

        <!-- Stat Card 3 -->
        <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-800 dark:bg-gray-900">
            <div class="flex items-center gap-4">
                <div class="rounded-xl bg-red-50 p-3 text-red-600 dark:bg-red-950/50 dark:text-red-400">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                </div>
                <div>
                    <p class="text-xs font-medium text-gray-500 dark:text-gray-400">Lisensi Kedaluwarsa</p>
                    <h4 class="text-2xl font-bold text-gray-900 dark:text-white">{{ $stats['expired_licenses'] }}</h4>
                </div>
            </div>
        </div>

        <!-- Stat Card 4 -->
        <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-800 dark:bg-gray-900">
            <div class="flex items-center gap-4">
                <div class="rounded-xl bg-purple-50 p-3 text-purple-600 dark:bg-purple-950/50 dark:text-purple-400">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 11c0 3.517-1.009 6.799-2.753 9.571m-3.44-2.04l.054-.09A13.916 13.916 0 009 11V7a4 4 0 00-8 0v4c0 2.648-.667 5.21-1.807 7.478m2.239-2.207A11.95 11.95 0 005 11V7a4 4 0 018 0v4c0 2.648.667 5.21 1.807 7.478" />
                    </svg>
                </div>
                <div>
                    <p class="text-xs font-medium text-gray-500 dark:text-gray-400">Aktif Perangkat</p>
                    <h4 class="text-2xl font-bold text-gray-900 dark:text-white">{{ $stats['total_activations'] }}</h4>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Table Section -->
    <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-800 dark:bg-gray-900">
        <div class="mb-4 flex items-center justify-between">
            <h3 class="text-lg font-bold text-gray-900 dark:text-white">Daftar Lisensi Pelanggan</h3>
            <div class="flex gap-2">
                <a href="{{ route('license-manager.license-key.index') }}" class="text-xs font-semibold text-indigo-600 dark:text-indigo-400 hover:underline">Semua Lisensi</a>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-gray-500 dark:text-gray-400">
                <thead class="bg-gray-50 text-xs font-semibold uppercase text-gray-700 dark:bg-gray-800 dark:text-gray-300">
                    <tr>
                        <th class="px-4 py-3">Nama Perusahaan</th>
                        <th class="px-4 py-3">Kunci Lisensi</th>
                        <th class="px-4 py-3">Batas User</th>
                        <th class="px-4 py-3">Masa Berlaku</th>
                        <th class="px-4 py-3">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                    @forelse($licenses as $license)
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/40">
                        <td class="px-4 py-3 font-semibold text-gray-900 dark:text-white">{{ $license->company_name }}</td>
                        <td class="px-4 py-3"><code class="rounded bg-slate-100 px-1.5 py-0.5 font-mono text-xs dark:bg-slate-800">{{ $license->license_key }}</code></td>
                        <td class="px-4 py-3 text-xs text-gray-700 dark:text-gray-300">{{ $license->max_users }} User</td>
                        <td class="px-4 py-3 text-xs text-gray-600 dark:text-gray-400">s.d {{ $license->expired_at->format('d/m/Y') }}</td>
                        <td class="px-4 py-3">
                            <span class="inline-flex rounded-full px-2 py-0.5 text-xs font-medium {{ $license->isValid() ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/30 dark:text-emerald-400' : 'bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-400' }}">
                                {{ $license->isValid() ? 'Aktif' : 'Expired/Inactive' }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-4 py-8 text-center text-gray-400">Belum ada data lisensi yang dikeluarkan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
