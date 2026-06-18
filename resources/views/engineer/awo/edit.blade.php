@extends('layouts.app')

@section('title', 'Edit Assembly Work Order')

@section('breadcrumb')
<li class="inline-flex items-center">
    <svg class="h-6 w-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/></svg>
    <a href="{{ route('engineer.awo.index') }}" class="ml-1 text-sm font-medium text-gray-700 hover:text-indigo-600 dark:text-gray-400 dark:hover:text-white md:ml-2">AWO</a>
</li>
<li class="inline-flex items-center">
    <svg class="h-6 w-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/></svg>
    <span class="ml-1 text-sm font-medium text-gray-500 dark:text-gray-400 md:ml-2">Edit</span>
</li>
@endsection

@section('content')
<div class="space-y-6 max-w-4xl">
    <div>
        <h1 class="text-2xl font-bold tracking-tight text-gray-900 dark:text-white">Edit Assembly Work Order</h1>
        <p class="text-sm text-gray-500 dark:text-gray-400">Sesuaikan kuantitas rencana perakitan, jadwal tanggal perakitan, dan catatan detail lainnya.</p>
    </div>

    <form action="{{ route('engineer.awo.update', $assemblyWorkOrder->id) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')

        <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-800 dark:bg-gray-900 space-y-4">
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300">Nomor Dokumen AWO</label>
                    <input type="text" value="{{ $assemblyWorkOrder->document_number }}" readonly 
                        class="mt-1.5 block w-full rounded-xl border-gray-300 bg-gray-100 text-gray-600 dark:bg-gray-800 dark:border-gray-700 dark:text-gray-400 px-4 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300">Pilih BOM Formula</label>
                    <input type="text" value="{{ $assemblyWorkOrder->bom->name }}" readonly 
                        class="mt-1.5 block w-full rounded-xl border-gray-300 bg-gray-100 text-gray-600 dark:bg-gray-800 dark:border-gray-700 dark:text-gray-400 px-4 py-2.5 text-sm">
                </div>
                <div>
                    <label for="planned_quantity" class="block text-sm font-semibold text-gray-700 dark:text-gray-300">Kuantitas Rencana Perakitan</label>
                    <div class="mt-1.5 relative rounded-xl shadow-sm">
                        <input type="number" name="planned_quantity" id="planned_quantity" step="0.0001" min="0.0001" value="{{ old('planned_quantity', $assemblyWorkOrder->planned_quantity) }}" required
                            class="block w-full rounded-xl border-gray-300 bg-gray-50 dark:bg-gray-850 dark:border-gray-700 text-gray-900 dark:text-white px-4 py-2.5 text-sm focus:border-indigo-500 focus:ring-indigo-500 @error('planned_quantity') border-red-500 @enderror">
                        <div class="absolute inset-y-0 right-0 flex items-center pr-4">
                            <span class="text-sm text-gray-400 font-semibold" id="unit-label">{{ $assemblyWorkOrder->bom->product_unit }}</span>
                        </div>
                    </div>
                    @error('planned_quantity')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="planned_date" class="block text-sm font-semibold text-gray-700 dark:text-gray-300">Tanggal Rencana Perakitan</label>
                    <input type="date" name="planned_date" id="planned_date" value="{{ old('planned_date', $assemblyWorkOrder->planned_date->toDateString()) }}" required
                        class="mt-1.5 block w-full rounded-xl border-gray-300 bg-gray-50 dark:bg-gray-850 dark:border-gray-700 text-gray-900 dark:text-white px-4 py-2.5 text-sm focus:border-indigo-500 focus:ring-indigo-500 @error('planned_date') border-red-500 @enderror">
                    @error('planned_date')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <label for="notes" class="block text-sm font-semibold text-gray-700 dark:text-gray-300">Catatan/Keterangan</label>
                <textarea name="notes" id="notes" rows="4"
                    class="mt-1.5 block w-full rounded-xl border-gray-300 bg-gray-50 dark:bg-gray-850 dark:border-gray-700 text-gray-900 dark:text-white px-4 py-2.5 text-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('notes', $assemblyWorkOrder->notes) }}</textarea>
                @error('notes')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="flex justify-end gap-3">
            <a href="{{ route('engineer.awo.index') }}" class="rounded-xl border border-gray-300 bg-white px-5 py-2.5 text-sm font-semibold text-gray-700 hover:bg-gray-50 transition dark:bg-gray-800 dark:text-gray-300 dark:border-gray-700 dark:hover:bg-gray-700">
                Batal
            </a>
            <button type="submit" class="rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white shadow hover:bg-indigo-500 transition">
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>
@endsection
