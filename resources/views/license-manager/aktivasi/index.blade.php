@extends('layouts.app')

@section('title', 'Aktivasi Lisensi')

@section('breadcrumb')
<li class="inline-flex items-center">
    <svg class="h-6 w-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/></svg>
    <a href="{{ route('license-manager.aktivasi.index') }}" class="ml-1 text-sm font-medium text-gray-700 hover:text-indigo-600 dark:text-gray-400 dark:hover:text-white md:ml-2">Aktivasi</a>
</li>
@endsection

@section('content')
<div class="space-y-6">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-gray-900 dark:text-white">Riwayat Aktivasi Perangkat</h1>
            <p class="text-sm text-gray-500 dark:text-gray-400">Kelola dan cabut otorisasi perangkat komputer lapangan yang menggunakan sistem manajemen.</p>
        </div>
        <a href="{{ route('license-manager.aktivasi.create') }}" class="inline-flex items-center gap-2 rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow hover:bg-indigo-500 transition">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Aktivasi Perangkat Baru
        </a>
    </div>

    <!-- Table -->
    <div class="rounded-2xl border border-gray-200 bg-white shadow-sm dark:border-gray-800 dark:bg-gray-900 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-gray-500 dark:text-gray-400">
                <thead class="bg-gray-50 text-xs font-semibold uppercase text-gray-700 dark:bg-gray-800 dark:text-gray-300">
                    <tr>
                        <th class="px-6 py-4">Nama Perangkat</th>
                        <th class="px-6 py-4">Hardware ID</th>
                        <th class="px-6 py-4">License Key</th>
                        <th class="px-6 py-4">IP Address</th>
                        <th class="px-6 py-4">Waktu Aktivasi</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
                    @forelse($activations as $act)
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/40">
                        <td class="px-6 py-4">
                            <div class="text-sm font-bold text-gray-900 dark:text-white">{{ $act->device_name }}</div>
                            <div class="text-[10px] text-gray-400">Oleh: {{ $act->activatedBy->name ?? 'System' }}</div>
                        </td>
                        <td class="px-6 py-4 font-mono text-xs text-gray-500">
                            {{ $act->device_id ?? 'N/A' }}
                        </td>
                        <td class="px-6 py-4 font-mono text-xs font-bold text-indigo-650 dark:text-indigo-400">
                            {{ $act->license->license_key }}
                            <div class="text-[9px] text-gray-400 font-semibold font-sans">{{ $act->license->company_name }}</div>
                        </td>
                        <td class="px-6 py-4 font-mono text-xs text-gray-700 dark:text-gray-300">
                            {{ $act->ip_address }}
                        </td>
                        <td class="px-6 py-4 text-xs font-semibold text-gray-600 dark:text-gray-400">
                            {{ $act->activated_at->format('d/m/Y H:i') }}
                        </td>
                        <td class="px-6 py-4">
                            <span class="inline-flex rounded-full px-2.5 py-1 text-[10px] font-bold border {{ $act->status === 'active' ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-gray-55 text-gray-500 border-gray-250 dark:bg-gray-800' }}">
                                {{ strtoupper($act->status) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right">
                            @if($act->status === 'active')
                            <form action="{{ route('license-manager.aktivasi.revoke', $act->id) }}" method="POST" onsubmit="return confirm('Cabut lisensi untuk perangkat ini? Perangkat ini akan segera diblokir aksesnya.')" class="inline">
                                @csrf
                                <button type="submit" class="rounded-lg bg-red-50 px-3 py-1.5 text-xs font-semibold text-red-600 hover:bg-red-100 transition dark:bg-red-950/20 dark:text-red-400">
                                    Cabut (Revoke)
                                </button>
                            </form>
                            @else
                            <span class="text-xs text-gray-400 italic">Dicabut</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-6 py-12 text-center text-gray-400">Belum ada riwayat aktivasi perangkat terdaftar.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($activations->hasPages())
        <div class="border-t border-gray-200 dark:border-gray-800 px-6 py-4">
            {{ $activations->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
