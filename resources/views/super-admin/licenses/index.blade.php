@extends('layouts.app')

@section('title', 'Manajemen Lisensi')

@section('breadcrumb')
<li class="inline-flex items-center">
    <svg class="h-6 w-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/></svg>
    <a href="{{ route('super-admin.licenses.index') }}" class="ml-1 text-sm font-medium text-gray-700 hover:text-indigo-600 dark:text-gray-400 dark:hover:text-white md:ml-2">Lisensi</a>
</li>
@endsection

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-gray-900 dark:text-white">Daftar Lisensi</h1>
            <p class="text-sm text-gray-500 dark:text-gray-400">Kelola lisensi berbayar pelanggan dan limitasi kapasitas user sistem.</p>
        </div>
        <a href="{{ route('super-admin.licenses.create') }}" class="inline-flex items-center gap-2 rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow hover:bg-indigo-500 transition">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Buat Lisensi Baru
        </a>
    </div>

    <!-- Table -->
    <div class="rounded-2xl border border-gray-200 bg-white shadow-sm dark:border-gray-800 dark:bg-gray-900 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-gray-500 dark:text-gray-400">
                <thead class="bg-gray-50 text-xs font-semibold uppercase text-gray-700 dark:bg-gray-800 dark:text-gray-300">
                    <tr>
                        <th class="px-6 py-4">Perusahaan</th>
                        <th class="px-6 py-4">Kunci Lisensi</th>
                        <th class="px-6 py-4">Maks User</th>
                        <th class="px-6 py-4">Tanggal Kedaluwarsa</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
                    @forelse($licenses as $license)
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/40">
                        <td class="px-6 py-4 font-semibold text-gray-900 dark:text-white">
                            {{ $license->company_name }}
                        </td>
                        <td class="px-6 py-4">
                            <code class="rounded bg-slate-100 dark:bg-slate-800 px-2 py-1 font-mono text-xs text-indigo-700 dark:text-indigo-400">{{ $license->license_key }}</code>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-700 dark:text-gray-300">
                            {{ $license->max_users }} User
                        </td>
                        <td class="px-6 py-4 text-xs font-semibold text-gray-600 dark:text-gray-400">
                            s.d {{ $license->expired_at->format('d/m/Y') }}
                        </td>
                        <td class="px-6 py-4">
                            <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold {{ $license->isValid() ? 'bg-emerald-50 text-emerald-700 border border-emerald-200 dark:bg-emerald-950/40 dark:text-emerald-400' : 'bg-red-50 text-red-700 border border-red-200 dark:bg-red-950/40 dark:text-red-400' }}">
                                {{ $license->isValid() ? 'Aktif' : 'Nonaktif/Expired' }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <div class="inline-flex items-center gap-2">
                                <a href="{{ route('super-admin.licenses.show', $license->id) }}" class="rounded-lg border border-gray-300 px-3 py-1.5 text-xs font-semibold text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-800 transition">
                                    Detail
                                </a>
                                <a href="{{ route('super-admin.licenses.edit', $license->id) }}" class="rounded-lg border border-gray-300 px-3 py-1.5 text-xs font-semibold text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-800 transition">
                                    Edit
                                </a>
                                <form action="{{ route('super-admin.licenses.destroy', $license->id) }}" method="POST" onsubmit="return confirm('Hapus lisensi ini?')" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="rounded-lg bg-red-50 px-3 py-1.5 text-xs font-semibold text-red-600 hover:bg-red-100 transition dark:bg-red-950/20 dark:text-red-400">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center text-gray-400">Belum ada lisensi terbit.</td>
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
