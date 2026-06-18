@extends('layouts.app')

@section('title', 'Buat Opname')

@section('breadcrumb')
<li class="inline-flex items-center">
    <svg class="h-6 w-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/></svg>
    <a href="{{ route('gudang.stock-opname.index') }}" class="ml-1 text-sm font-medium text-gray-700 hover:text-indigo-600 dark:text-gray-400 dark:hover:text-white md:ml-2">Stock Opname</a>
</li>
<li class="inline-flex items-center">
    <svg class="h-6 w-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/></svg>
    <span class="ml-1 text-sm font-medium text-gray-500 dark:text-gray-400 md:ml-2">Buat</span>
</li>
@endsection

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
    <div>
        <h1 class="text-2xl font-bold tracking-tight text-gray-900 dark:text-white">Inisiasi Stock Opname</h1>
        <p class="text-sm text-gray-500 dark:text-gray-400">Pilih lokasi gudang untuk menarik data stok sistem sebelum memverifikasi jumlah fisik lapangan.</p>
    </div>

    <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-800 dark:bg-gray-900">
        <form action="{{ route('gudang.stock-opname.store') }}" method="POST" class="space-y-6">
            @csrf

            <!-- Document Number -->
            <div>
                <label for="document_number" class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Nomor Dokumen</label>
                <input type="text" name="document_number" id="document_number" required readonly value="{{ $docNumber }}"
                    class="mt-1 block w-full rounded-xl border-gray-300 bg-gray-50 dark:bg-gray-900 text-gray-500 px-4 py-2.5 text-sm">
            </div>

            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                <!-- Opname Date -->
                <div>
                    <label for="opname_date" class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Tanggal Audit</label>
                    <input type="date" name="opname_date" id="opname_date" required value="{{ old('opname_date', date('Y-m-d')) }}"
                        class="mt-1 block w-full rounded-xl border-gray-300 dark:bg-gray-800 dark:border-gray-700 text-gray-900 dark:text-white px-4 py-2.5 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <!-- Location -->
                <div>
                    <label for="location_id" class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Target Lokasi Gudang</label>
                    <select name="location_id" id="location_id" required
                        class="mt-1 block w-full rounded-xl border-gray-300 dark:bg-gray-800 dark:border-gray-700 text-gray-900 dark:text-white px-4 py-2.5 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="">Pilih Gudang / Area...</option>
                        @foreach($locations as $loc)
                            <option value="{{ $loc->id }}">{{ $loc->name }} ({{ $loc->code }})</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- Notes -->
            <div>
                <label for="notes" class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Keterangan / Notes</label>
                <input type="text" name="notes" id="notes" placeholder="Misal: Opname Rutin Bulanan Juni 2026" value="{{ old('notes') }}"
                    class="mt-1 block w-full rounded-xl border-gray-300 dark:bg-gray-800 dark:border-gray-700 text-gray-900 dark:text-white px-4 py-2.5 text-sm focus:border-indigo-500 focus:ring-indigo-500">
            </div>

            <!-- Warning Alert -->
            <div class="rounded-xl bg-amber-50 border border-amber-200 p-4 text-sm text-amber-800 dark:bg-amber-950/20 dark:border-amber-900/30 dark:text-amber-400">
                ⚠️ **PENTING**: Sistem akan secara otomatis mengimpor seluruh jenis material yang memiliki riwayat stok aktif di lokasi yang Anda pilih untuk dilakukan verifikasi opname fisik.
            </div>

            <!-- Submit -->
            <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-100 dark:border-gray-800">
                <a href="{{ route('gudang.stock-opname.index') }}" class="rounded-xl border border-gray-300 px-5 py-2.5 text-sm font-semibold text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-800 transition">
                    Batal
                </a>
                <button type="submit" class="rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white shadow hover:bg-indigo-500 transition">
                    Buat Dokumen Opname
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
