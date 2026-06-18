@extends('layouts.app')

@section('title', 'Manajemen Formula')

@section('breadcrumb')
<li class="inline-flex items-center">
    <svg class="h-6 w-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/></svg>
    <a href="{{ route('super-admin.formulas.index') }}" class="ml-1 text-sm font-medium text-gray-700 hover:text-indigo-600 dark:text-gray-400 dark:hover:text-white md:ml-2">Formula</a>
</li>
@endsection

@section('content')
<div class="space-y-6">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-gray-900 dark:text-white">Daftar Formula Rakitan</h1>
            <p class="text-sm text-gray-500 dark:text-gray-400">Kelola master formula/resep campuran komponen untuk perakitan modular.</p>
        </div>
        <a href="{{ route('super-admin.formulas.create') }}" class="inline-flex items-center gap-2 rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow hover:bg-indigo-500 transition">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Tambah Formula
        </a>
    </div>

    <!-- Search/Filter -->
    <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-800 dark:bg-gray-900">
        <form action="{{ route('super-admin.formulas.index') }}" method="GET" class="flex flex-col gap-4 sm:flex-row">
            <div class="flex-1">
                <select name="status" onchange="this.form.submit()" class="block w-full rounded-xl border-gray-300 bg-gray-50 dark:bg-gray-800 dark:border-gray-700 text-gray-900 dark:text-white px-4 py-2.5 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                    <option value="">Semua Status</option>
                    <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Draft</option>
                    <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Approved</option>
                    <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Rejected</option>
                </select>
            </div>
        </form>
    </div>

    <!-- Table -->
    <div class="rounded-2xl border border-gray-200 bg-white shadow-sm dark:border-gray-800 dark:bg-gray-900 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-gray-500 dark:text-gray-400">
                <thead class="bg-gray-50 text-xs font-semibold uppercase text-gray-700 dark:bg-gray-800 dark:text-gray-300">
                    <tr>
                        <th class="px-6 py-4">Kode Formula</th>
                        <th class="px-6 py-4">Nama Formula</th>
                        <th class="px-6 py-4">Dibuat Oleh</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
                    @forelse($formulas as $formula)
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/40">
                        <td class="px-6 py-4 font-mono text-xs text-gray-900 dark:text-white font-semibold">
                            {{ $formula->code }}
                        </td>
                        <td class="px-6 py-4">
                            <div class="text-sm font-semibold text-gray-900 dark:text-white">{{ $formula->name }}</div>
                            <div class="text-xs text-gray-500">{{ Str::limit($formula->description, 50) }}</div>
                        </td>
                        <td class="px-6 py-4 text-xs text-gray-600 dark:text-gray-400">
                            {{ $formula->creator->name ?? 'System' }}
                        </td>
                        <td class="px-6 py-4">
                            @php
                                $colors = [
                                    'draft' => 'bg-gray-50 text-gray-700 border-gray-200 dark:bg-gray-800 dark:text-gray-300',
                                    'approved' => 'bg-emerald-50 text-emerald-700 border-emerald-200 dark:bg-emerald-950/40 dark:text-emerald-400',
                                    'rejected' => 'bg-red-50 text-red-700 border-red-200 dark:bg-red-950/40 dark:text-red-400'
                                ];
                                $color = $colors[$formula->status] ?? $colors['draft'];
                            @endphp
                            <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold {{ $color }} border">
                                {{ ucfirst($formula->status) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <div class="inline-flex items-center gap-2">
                                <a href="{{ route('super-admin.formulas.show', $formula->id) }}" class="rounded-lg border border-gray-300 px-3 py-1.5 text-xs font-semibold text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-800 transition">
                                    Detail
                                </a>
                                <a href="{{ route('super-admin.formulas.edit', $formula->id) }}" class="rounded-lg border border-gray-300 px-3 py-1.5 text-xs font-semibold text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-800 transition">
                                    Edit
                                </a>
                                <form action="{{ route('super-admin.formulas.destroy', $formula->id) }}" method="POST" onsubmit="return confirm('Hapus formula ini?')" class="inline">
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
                        <td colspan="5" class="px-6 py-12 text-center text-gray-400">Belum ada formula terdaftar.</td>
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
