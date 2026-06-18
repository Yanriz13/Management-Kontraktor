@extends('layouts.app')

@section('title', 'Detail Lisensi')

@section('breadcrumb')
<li class="inline-flex items-center">
    <svg class="h-6 w-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/></svg>
    <a href="{{ route('license-manager.license-key.index') }}" class="ml-1 text-sm font-medium text-gray-700 hover:text-indigo-600 dark:text-gray-400 dark:hover:text-white md:ml-2">Lisensi</a>
</li>
<li class="inline-flex items-center">
    <svg class="h-6 w-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/></svg>
    <span class="ml-1 text-sm font-medium text-gray-500 dark:text-gray-400 md:ml-2">Detail</span>
</li>
@endsection

@section('content')
<div class="space-y-6">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-gray-900 dark:text-white">Detail Lisensi Kontraktor</h1>
            <p class="text-sm text-gray-500 dark:text-gray-400">Informasi lengkap license key, perusahaan pemakai, dan hak akses aktif.</p>
        </div>
        <a href="{{ route('license-manager.license-key.index') }}" class="rounded-xl border border-gray-300 bg-white px-4 py-2.5 text-sm font-semibold text-gray-700 hover:bg-gray-50 transition dark:bg-gray-800 dark:text-gray-300 dark:border-gray-700 dark:hover:bg-gray-700">
            Kembali
        </a>
    </div>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        <!-- License info card -->
        <div class="lg:col-span-1 space-y-6">
            <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-800 dark:bg-gray-900">
                <h3 class="text-sm font-bold text-gray-900 dark:text-white mb-4">Informasi Kunci Lisensi</h3>
                
                <div class="space-y-4">
                    <div class="p-4 bg-gray-50 border rounded-xl dark:bg-gray-950 dark:border-gray-800 text-center">
                        <span class="text-xs text-gray-400 font-semibold block uppercase">LICENSE KEY</span>
                        <span class="text-sm font-mono font-bold text-indigo-600 dark:text-indigo-400 block mt-1 select-all">{{ $license->license_key }}</span>
                    </div>

                    <div class="border-t border-gray-100 dark:border-gray-800 pt-3 space-y-2 text-xs">
                        <p class="flex justify-between">
                            <span class="text-gray-450">Perusahaan:</span>
                            <strong class="text-gray-800 dark:text-gray-200">{{ $license->company_name }}</strong>
                        </p>
                        <p class="flex justify-between">
                            <span class="text-gray-450">Email Kontak:</span>
                            <strong class="text-gray-800 dark:text-gray-200 font-mono">{{ $license->contact_email }}</strong>
                        </p>
                        <p class="flex justify-between">
                            <span class="text-gray-450">Telepon:</span>
                            <strong class="text-gray-800 dark:text-gray-200">{{ $license->contact_phone ?? '-' }}</strong>
                        </p>
                        <p class="flex justify-between">
                            <span class="text-gray-450">Kapasitas User:</span>
                            <strong class="text-gray-800 dark:text-gray-200">{{ $license->max_users }} Maksimal</strong>
                        </p>
                        <p class="flex justify-between">
                            <span class="text-gray-450">Aktif Terpakai:</span>
                            <strong class="text-indigo-600 dark:text-indigo-400 font-bold">{{ $license->active_activations_count }} Aktivasi</strong>
                        </p>
                        <p class="flex justify-between">
                            <span class="text-gray-450">Tanggal Mulai:</span>
                            <strong class="text-gray-800 dark:text-gray-200">{{ $license->issued_at->format('d/m/Y') }}</strong>
                        </p>
                        <p class="flex justify-between">
                            <span class="text-gray-450">Tanggal Expired:</span>
                            <strong class="text-gray-850 dark:text-gray-200">{{ $license->expired_at->format('d/m/Y') }}</strong>
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Active device list -->
        <div class="lg:col-span-2">
            <div class="rounded-2xl border border-gray-200 bg-white shadow-sm dark:border-gray-800 dark:bg-gray-900 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-800">
                    <h3 class="text-base font-bold text-gray-900 dark:text-white">Daftar Aktivasi Perangkat Terdaftar</h3>
                    <p class="text-xs text-gray-500 mt-0.5">Daftar perangkat keras (komputer/tablet lapangan) yang aktif menggunakan lisensi ini.</p>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm text-gray-500 dark:text-gray-400">
                        <thead class="bg-gray-50 text-xs font-semibold uppercase text-gray-700 dark:bg-gray-800 dark:text-gray-300">
                            <tr>
                                <th class="px-6 py-3">Nama Perangkat</th>
                                <th class="px-6 py-3">Hardware ID</th>
                                <th class="px-6 py-3">Alamat IP</th>
                                <th class="px-6 py-3">Tanggal Aktivasi</th>
                                <th class="px-6 py-3">Status</th>
                                <th class="px-6 py-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
                            @forelse($license->activations as $act)
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/40">
                                <td class="px-6 py-4 font-semibold text-gray-900 dark:text-white">
                                    {{ $act->device_name }}
                                </td>
                                <td class="px-6 py-4 font-mono text-xs text-gray-500">
                                    {{ $act->device_id ?? 'N/A' }}
                                </td>
                                <td class="px-6 py-4 font-mono text-xs">
                                    {{ $act->ip_address }}
                                </td>
                                <td class="px-6 py-4 text-xs font-medium">
                                    {{ $act->activated_at->format('d/m/Y H:i') }}
                                </td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex rounded-full px-2 py-0.5 text-[9px] font-bold border {{ $act->status === 'active' ? 'bg-emerald-50 text-emerald-700 border-emerald-250' : 'bg-gray-50 text-gray-500 border-gray-250 dark:bg-gray-800' }}">
                                        {{ strtoupper($act->status) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    @if($act->status === 'active')
                                    <form action="{{ route('license-manager.aktivasi.revoke', $act->id) }}" method="POST" onsubmit="return confirm('Cabut lisensi untuk perangkat ini? Perangkat ini akan segera diblokir aksesnya.')" class="inline">
                                        @csrf
                                        <button type="submit" class="rounded-lg bg-red-50 px-2 py-1 text-xs font-semibold text-red-650 hover:bg-red-100 transition dark:bg-red-950/20 dark:text-red-400">
                                            Cabut (Revoke)
                                        </button>
                                    </form>
                                    @else
                                    <span class="text-xs text-gray-400 italic">Revoked</span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center text-gray-450">Belum ada perangkat yang diaktivasi menggunakan lisensi ini.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
