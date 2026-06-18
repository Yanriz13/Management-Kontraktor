@extends('layouts.app')

@section('title', 'Edit Material')

@section('breadcrumb')
<li class="inline-flex items-center">
    <svg class="h-6 w-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/></svg>
    <a href="{{ route('super-admin.materials.index') }}" class="ml-1 text-sm font-medium text-gray-700 hover:text-indigo-600 dark:text-gray-400 dark:hover:text-white md:ml-2">Material</a>
</li>
<li class="inline-flex items-center">
    <svg class="h-6 w-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/></svg>
    <span class="ml-1 text-sm font-medium text-gray-500 dark:text-gray-400 md:ml-2">Edit</span>
</li>
@endsection

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
    <div>
        <h1 class="text-2xl font-bold tracking-tight text-gray-900 dark:text-white">Edit Material</h1>
        <p class="text-sm text-gray-500 dark:text-gray-400">Modifikasi master data material.</p>
    </div>

    <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-800 dark:bg-gray-900">
        <form action="{{ route('super-admin.materials.update', $material->id) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                <!-- Code -->
                <div>
                    <label for="code" class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Kode Material</label>
                    <input type="text" name="code" id="code" required value="{{ old('code', $material->code) }}"
                        class="mt-1 block w-full rounded-xl border-gray-300 dark:bg-gray-800 dark:border-gray-700 text-gray-900 dark:text-white px-4 py-2.5 text-sm focus:border-indigo-500 focus:ring-indigo-500 @error('code') border-red-500 @enderror">
                    @error('code')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Name -->
                <div>
                    <label for="name" class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Nama Material</label>
                    <input type="text" name="name" id="name" required value="{{ old('name', $material->name) }}"
                        class="mt-1 block w-full rounded-xl border-gray-300 dark:bg-gray-800 dark:border-gray-700 text-gray-900 dark:text-white px-4 py-2.5 text-sm focus:border-indigo-500 focus:ring-indigo-500 @error('name') border-red-500 @enderror">
                    @error('name')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 gap-6 sm:grid-cols-3">
                <!-- Category -->
                <div>
                    <label for="category" class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Kategori</label>
                    <input type="text" name="category" id="category" value="{{ old('category', $material->category) }}"
                        class="mt-1 block w-full rounded-xl border-gray-300 dark:bg-gray-800 dark:border-gray-700 text-gray-900 dark:text-white px-4 py-2.5 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <!-- Unit -->
                <div>
                    <label for="unit" class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Unit Satuan</label>
                    <input type="text" name="unit" id="unit" required value="{{ old('unit', $material->unit) }}"
                        class="mt-1 block w-full rounded-xl border-gray-300 dark:bg-gray-800 dark:border-gray-700 text-gray-900 dark:text-white px-4 py-2.5 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <!-- Price -->
                <div>
                    <label for="price" class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Harga Estimasi (Rp)</label>
                    <input type="number" name="price" id="price" value="{{ old('price', $material->price) }}"
                        class="mt-1 block w-full rounded-xl border-gray-300 dark:bg-gray-800 dark:border-gray-700 text-gray-900 dark:text-white px-4 py-2.5 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                </div>
            </div>

            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                <!-- Vendor -->
                <div>
                    <label for="vendor_id" class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Default Supplier / Vendor</label>
                    <select name="vendor_id" id="vendor_id"
                        class="mt-1 block w-full rounded-xl border-gray-300 dark:bg-gray-800 dark:border-gray-700 text-gray-900 dark:text-white px-4 py-2.5 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="">Pilih Vendor...</option>
                        @foreach($vendors as $vendor)
                            <option value="{{ $vendor->id }}" {{ old('vendor_id', $material->vendor_id) == $vendor->id ? 'selected' : '' }}>{{ $vendor->name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Min Stock -->
                <div>
                    <label for="min_stock" class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Minimum Stock Warning</label>
                    <input type="number" name="min_stock" id="min_stock" value="{{ old('min_stock', $material->min_stock) }}"
                        class="mt-1 block w-full rounded-xl border-gray-300 dark:bg-gray-800 dark:border-gray-700 text-gray-900 dark:text-white px-4 py-2.5 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                </div>
            </div>

            <!-- Status -->
            <div>
                <label for="status" class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Status Material</label>
                <select name="status" id="status" required
                    class="mt-1 block w-full rounded-xl border-gray-300 dark:bg-gray-800 dark:border-gray-700 text-gray-900 dark:text-white px-4 py-2.5 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                    <option value="active" {{ old('status', $material->status) === 'active' ? 'selected' : '' }}>Aktif</option>
                    <option value="inactive" {{ old('status', $material->status) === 'inactive' ? 'selected' : '' }}>Nonaktif</option>
                </select>
            </div>

            <!-- Submit -->
            <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-100 dark:border-gray-800">
                <a href="{{ route('super-admin.materials.index') }}" class="rounded-xl border border-gray-300 px-5 py-2.5 text-sm font-semibold text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-800 transition">
                    Batal
                </a>
                <button type="submit" class="rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white shadow hover:bg-indigo-500 transition">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
