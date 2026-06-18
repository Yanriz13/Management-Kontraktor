@extends('layouts.app')

@section('title', 'Manajemen Lisensi')

@section('breadcrumb')
<li class="inline-flex items-center">
    <svg class="h-6 w-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/></svg>
    <a href="{{ route('license-manager.license-key.index') }}" class="ml-1 text-sm font-medium text-gray-700 hover:text-indigo-600 dark:text-gray-400 dark:hover:text-white md:ml-2">Lisensi</a>
</li>
@endsection

@section('content')
<div class="space-y-6">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-gray-900 dark:text-white">Daftar Lisensi Kontraktor</h1>
            <p class="text-sm text-gray-500 dark:text-gray-400">Kelola kunci lisensi terbitan, kapasitas user maksimal, status masa aktif, dan kuota aktivasi perangkat.</p>
        </div>
    </div>

    <!-- Filter Tab/Buttons -->
    <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-800 dark:bg-gray-900 flex flex-wrap gap-2 items-center justify-between">
        <form action="{{ route('license-manager.license-key.index') }}" method="GET" class="flex items-center gap-2">
            <a href="{{ route('license-manager.license-key.index') }}" class="rounded-xl px-4 py-2 text-xs font-semibold {{ !request('status') ? 'bg-indigo-600 text-white' : 'bg-gray-50 text-gray-600 dark:bg-gray-800 dark:text-gray-300 hover:bg-gray-100' }} transition">
                Semua
            </a>
            <a href="{{ route('license-manager.license-key.index', ['status' => 'active']) }}" class="rounded-xl px-4 py-2 text-xs font-semibold {{ request('status') === 'active' ? 'bg-emerald-600 text-white' : 'bg-gray-50 text-gray-600 dark:bg-gray-800 dark:text-gray-300 hover:bg-gray-100' }} transition">
                Aktif
            </a>
            <a href="{{ route('license-manager.license-key.index', ['status' => 'expired']) }}" class="rounded-xl px-4 py-2 text-xs font-semibold {{ request('status') === 'expired' ? 'bg-red-650 text-white' : 'bg-gray-50 text-gray-600 dark:bg-gray-800 dark:text-gray-300 hover:bg-gray-100' }} transition">
                Expired (Kedaluwarsa)
            </a>
            <a href="{{ route('license-manager.license-key.index', ['status' => 'inactive']) }}" class="rounded-xl px-4 py-2 text-xs font-semibold {{ request('status') === 'inactive' ? 'bg-gray-500 text-white' : 'bg-gray-50 text-gray-600 dark:bg-gray-800 dark:text-gray-300 hover:bg-gray-100' }} transition">
                Nonaktif
            </a>
        </form>
    </div>

    <!-- Table -->
    <div class="rounded-2xl border border-gray-200 bg-white shadow-sm dark:border-gray-800 dark:bg-gray-900 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-gray-500 dark:text-gray-400">
                <thead class="bg-gray-50 text-xs font-semibold uppercase text-gray-700 dark:bg-gray-800 dark:text-gray-300">
                    <tr>
                        <th class="px-6 py-4">Perusahaan</th>
                        <th class="px-6 py-4">Kontak Email</th>
                        <th class="px-6 py-4">License Key</th>
                        <th class="px-6 py-4 text-center">Aktivasi User</th>
                        <th class="px-6 py-4">Masa Berlaku</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
                    @forelse($licenses as $lic)
                    @php
                        $expired = $lic->expired_at->isPast();
                        $statusClass = $lic->is_active && !$expired ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-red-50 text-red-700 border-red-200';
                        $statusText = $lic->is_active && !$expired ? 'ACTIVE' : ($expired ? 'EXPIRED' : 'INACTIVE');
                    @endphp
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/40">
                        <td class="px-6 py-4 font-bold text-gray-900 dark:text-white">
                            {{ $lic->company_name }}
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-700 dark:text-gray-300">
                            {{ $lic->contact_email }}
                        </td>
                        <td class="px-6 py-4 font-mono text-xs font-bold text-indigo-650 dark:text-indigo-400">
                            {{ $lic->license_key }}
                        </td>
                        <td class="px-6 py-4 text-center font-semibold text-gray-900 dark:text-white">
                            {{ $lic->active_activations_count }} / {{ $lic->max_users }}
                        </td>
                        <td class="px-6 py-4 text-xs font-semibold text-gray-600 dark:text-gray-400">
                            {{ $lic->issued_at->format('d/m/Y') }} - {{ $lic->expired_at->format('d/m/Y') }}
                        </td>
                        <td class="px-6 py-4">
                            <span class="inline-flex rounded-full px-2 py-0.5 text-[10px] font-bold border {{ $statusClass }}">
                                {{ $statusText }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <a href="{{ route('license-manager.license-key.show', $lic->id) }}" class="rounded-lg border border-gray-300 px-3 py-1.5 text-xs font-semibold text-gray-750 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-800 transition">
                                Buka Aktivasi
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-6 py-12 text-center text-gray-400">Belum ada license key terbitan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($licenses->hasPages())
        <div class="border-t border-gray-200 dark:border-gray-800 px-6 py-4">
            {{ $licenses->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
