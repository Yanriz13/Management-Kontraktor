@extends('layouts.app')

@section('title', 'Detail Lisensi')

@section('breadcrumb')
<li class="inline-flex items-center">
    <svg class="h-6 w-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/></svg>
    <a href="{{ route('super-admin.licenses.index') }}" class="ml-1 text-sm font-medium text-gray-700 hover:text-indigo-600 dark:text-gray-400 dark:hover:text-white md:ml-2">Lisensi</a>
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
            <h1 class="text-2xl font-bold tracking-tight text-gray-900 dark:text-white">Detail Lisensi: {{ $license->company_name }}</h1>
            <p class="text-sm text-gray-500 dark:text-gray-400">ID Kunci: <code class="font-mono text-xs">{{ $license->license_key }}</code></p>
        </div>
        <a href="{{ route('super-admin.licenses.index') }}" class="rounded-xl border border-gray-300 bg-white px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50 dark:bg-gray-900 dark:text-gray-300 dark:border-gray-800 transition">
            Kembali
        </a>
    </div>

    <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
        <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-800 dark:bg-gray-900 space-y-3">
            <h3 class="text-sm font-bold text-gray-900 dark:text-white uppercase tracking-wider">Informasi Lisensi</h3>
            <div class="text-sm text-gray-600 dark:text-gray-400 space-y-2">
                <div class="flex justify-between border-b pb-1"><span class="font-medium text-gray-500">Pemegang Lisensi:</span> <span>{{ $license->company_name }}</span></div>
                <div class="flex justify-between border-b pb-1"><span class="font-medium text-gray-500">Email Utama:</span> <span>{{ $license->contact_email }}</span></div>
                <div class="flex justify-between border-b pb-1"><span class="font-medium text-gray-500">Maksimal User:</span> <span>{{ $license->max_users }} Pengguna</span></div>
                <div class="flex justify-between border-b pb-1"><span class="font-medium text-gray-500">Dibuat Sejak:</span> <span>{{ $license->issued_at->format('d/m/Y') }}</span></div>
                <div class="flex justify-between border-b pb-1"><span class="font-medium text-gray-500">Masa Kedaluwarsa:</span> <span class="font-semibold">{{ $license->expired_at->format('d/m/Y') }}</span></div>
            </div>
        </div>

        <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-800 dark:bg-gray-900 space-y-4">
            <h3 class="text-sm font-bold text-gray-900 dark:text-white uppercase tracking-wider">Modul & Integrasi Aktif</h3>
            <div class="flex flex-wrap gap-2">
                @forelse($license->features ?? [] as $feature)
                <span class="inline-flex items-center rounded-lg bg-indigo-50 border border-indigo-200 px-3 py-1 text-xs font-semibold text-indigo-700 dark:bg-indigo-950/40 dark:text-indigo-400">
                    {{ ucfirst($feature) }}
                </span>
                @empty
                <p class="text-sm text-gray-400">Tidak ada modul khusus diaktifkan.</p>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Active Device Activations -->
    <div class="rounded-2xl border border-gray-200 bg-white shadow-sm dark:border-gray-800 dark:bg-gray-900 overflow-hidden">
        <div class="px-6 py-4 bg-gray-50 dark:bg-gray-800 border-b border-gray-250/50">
            <h3 class="text-sm font-bold text-gray-900 dark:text-white uppercase tracking-wider">Perangkat / Device Teraktivasi</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-gray-500 dark:text-gray-400">
                <thead class="bg-gray-50 text-xs font-semibold uppercase text-gray-700 dark:bg-gray-800 dark:text-gray-300">
                    <tr>
                        <th class="px-6 py-3">Nama Perangkat</th>
                        <th class="px-6 py-3">IP Address</th>
                        <th class="px-6 py-3">Status</th>
                        <th class="px-6 py-3">Tanggal Aktivasi</th>
                        <th class="px-6 py-3">Diaktivasi Oleh</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
                    @forelse($license->activations as $activation)
                    <tr>
                        <td class="px-6 py-4 font-semibold text-gray-900 dark:text-white">
                            {{ $activation->device_name ?? 'Unknown Device' }}
                        </td>
                        <td class="px-6 py-4 font-mono text-xs">
                            {{ $activation->ip_address ?? '-' }}
                        </td>
                        <td class="px-6 py-4">
                            <span class="inline-flex rounded-full px-2 py-0.5 text-xs font-semibold {{ $activation->status === 'active' ? 'bg-emerald-100 text-emerald-800' : 'bg-gray-100 text-gray-800' }}">
                                {{ ucfirst($activation->status) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-xs">
                            {{ $activation->activated_at->format('d/m/Y H:i') }}
                        </td>
                        <td class="px-6 py-4 text-xs">
                            {{ $activation->activatedBy->name ?? '-' }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-8 text-center text-gray-400">Belum ada perangkat yang mengaktivasi lisensi ini.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
