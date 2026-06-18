@extends('layouts.app')

@section('title', 'Buat AWO')

@section('breadcrumb')
<li class="inline-flex items-center">
    <svg class="h-6 w-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/></svg>
    <a href="{{ route('engineer.awo.index') }}" class="ml-1 text-sm font-medium text-gray-700 hover:text-indigo-600 dark:text-gray-400 dark:hover:text-white md:ml-2">AWO</a>
</li>
<li class="inline-flex items-center">
    <svg class="h-6 w-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/></svg>
    <span class="ml-1 text-sm font-medium text-gray-500 dark:text-gray-400 md:ml-2">Buat</span>
</li>
@endsection

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
    <div>
        <h1 class="text-2xl font-bold tracking-tight text-gray-900 dark:text-white">Rilis Perintah Kerja Perakitan (AWO)</h1>
        <p class="text-sm text-gray-500 dark:text-gray-400">Pilih BOM acuan serta tentukan jumlah target produk rakitan modular.</p>
    </div>

    <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-800 dark:bg-gray-900">
        <form action="{{ route('engineer.awo.store') }}" method="POST" class="space-y-6">
            @csrf

            <!-- Document Number -->
            <div>
                <label for="document_number" class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Nomor Dokumen AWO</label>
                <input type="text" name="document_number" id="document_number" required readonly value="{{ $docNumber }}"
                    class="mt-1 block w-full rounded-xl border-gray-300 bg-gray-50 dark:bg-gray-900 text-gray-500 px-4 py-2.5 text-sm font-mono">
            </div>

            <!-- BOM Selection -->
            <div>
                <label for="bom_id" class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Bill of Material (BOM) Acuan</label>
                <select name="bom_id" id="bom_id" required
                    class="mt-1 block w-full rounded-xl border-gray-300 dark:bg-gray-800 dark:border-gray-700 text-gray-900 dark:text-white px-4 py-2.5 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                    <option value="">Pilih BOM Aktif...</option>
                    @foreach($boms as $bom)
                        <option value="{{ $bom->id }}">{{ $bom->name }} ({{ $bom->code }}) — Output: {{ $bom->product_name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                <!-- Planned Quantity -->
                <div>
                    <label for="planned_quantity" class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Target Jumlah Produksi</label>
                    <input type="number" name="planned_quantity" id="planned_quantity" step="0.0001" min="0.0001" required placeholder="10.0" value="1"
                        class="mt-1 block w-full rounded-xl border-gray-300 dark:bg-gray-800 dark:border-gray-700 text-gray-900 dark:text-white px-4 py-2.5 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <!-- Planned Date -->
                <div>
                    <label for="planned_date" class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Tanggal Rencana Perakitan</label>
                    <input type="date" name="planned_date" id="planned_date" required value="{{ old('planned_date', date('Y-m-d')) }}"
                        class="mt-1 block w-full rounded-xl border-gray-300 dark:bg-gray-800 dark:border-gray-700 text-gray-900 dark:text-white px-4 py-2.5 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                </div>
            </div>

            <!-- Notes -->
            <div>
                <label for="notes" class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Catatan Pekerjaan</label>
                <input type="text" name="notes" id="notes" placeholder="Petunjuk khusus perakitan lapangan..." value="{{ old('notes') }}"
                    class="mt-1 block w-full rounded-xl border-gray-300 dark:bg-gray-800 dark:border-gray-700 text-gray-900 dark:text-white px-4 py-2.5 text-sm focus:border-indigo-500 focus:ring-indigo-500">
            </div>

            <!-- Warning -->
            <div class="rounded-xl bg-blue-50 border border-blue-200 p-4 text-sm text-blue-800 dark:bg-blue-950/20 dark:border-blue-900/30 dark:text-blue-400">
                ℹ️ **KETERANGAN**: Bahan baku pendukung perakitan akan dihitung secara otomatis berdasarkan rasio komposisi di dokumen BOM dan dimasukkan ke worksheet operator.
            </div>

            <!-- Submit -->
            <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-100 dark:border-gray-800">
                <a href="{{ route('engineer.awo.index') }}" class="rounded-xl border border-gray-300 px-5 py-2.5 text-sm font-semibold text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-800 transition">
                    Batal
                </a>
                <button type="submit" class="rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white shadow hover:bg-indigo-500 transition">
                    Buat AWO
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
