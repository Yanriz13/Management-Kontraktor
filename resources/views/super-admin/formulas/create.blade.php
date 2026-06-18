@extends('layouts.app')

@section('title', 'Buat Formula')

@section('breadcrumb')
<li class="inline-flex items-center">
    <svg class="h-6 w-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/></svg>
    <a href="{{ route('super-admin.formulas.index') }}" class="ml-1 text-sm font-medium text-gray-700 hover:text-indigo-600 dark:text-gray-400 dark:hover:text-white md:ml-2">Formula</a>
</li>
<li class="inline-flex items-center">
    <svg class="h-6 w-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/></svg>
    <span class="ml-1 text-sm font-medium text-gray-500 dark:text-gray-400 md:ml-2">Tambah</span>
</li>
@endsection

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div>
        <h1 class="text-2xl font-bold tracking-tight text-gray-900 dark:text-white">Buat Formula Baru</h1>
        <p class="text-sm text-gray-500 dark:text-gray-400">Definisikan spesifikasi komposisi material baru untuk perakitan unit modular.</p>
    </div>

    <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-800 dark:bg-gray-900">
        <form action="{{ route('super-admin.formulas.store') }}" method="POST" class="space-y-6">
            @csrf

            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                <!-- Code -->
                <div>
                    <label for="code" class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Kode Formula</label>
                    <input type="text" name="code" id="code" required placeholder="FRM-XXX" value="{{ old('code') }}"
                        class="mt-1 block w-full rounded-xl border-gray-300 dark:bg-gray-800 dark:border-gray-700 text-gray-900 dark:text-white px-4 py-2.5 text-sm focus:border-indigo-500 focus:ring-indigo-500 @error('code') border-red-500 @enderror">
                    @error('code')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Name -->
                <div>
                    <label for="name" class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Nama Formula</label>
                    <input type="text" name="name" id="name" required placeholder="Formula Perakitan Tangga Baja" value="{{ old('name') }}"
                        class="mt-1 block w-full rounded-xl border-gray-300 dark:bg-gray-800 dark:border-gray-700 text-gray-900 dark:text-white px-4 py-2.5 text-sm focus:border-indigo-500 focus:ring-indigo-500 @error('name') border-red-500 @enderror">
                    @error('name')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Description -->
            <div>
                <label for="description" class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Keterangan / Deskripsi</label>
                <textarea name="description" id="description" rows="2" placeholder="Detail deskripsi mengenai penggunaan formula..."
                    class="mt-1 block w-full rounded-xl border-gray-300 dark:bg-gray-800 dark:border-gray-700 text-gray-900 dark:text-white px-4 py-2.5 text-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('description') }}</textarea>
            </div>

            <!-- Formula Items (Materials Table) -->
            <div>
                <div class="mb-3 flex items-center justify-between">
                    <h3 class="text-sm font-bold text-gray-900 dark:text-white">Komposisi Formula (Material)</h3>
                    <button type="button" onclick="addRow()" class="inline-flex items-center gap-1.5 rounded-lg bg-indigo-50 px-3 py-1.5 text-xs font-semibold text-indigo-700 hover:bg-indigo-100 transition dark:bg-indigo-950/40 dark:text-indigo-400">
                        + Tambah Item
                    </button>
                </div>

                <div class="overflow-x-auto rounded-xl border border-gray-250/60 dark:border-gray-800">
                    <table class="w-full text-left text-sm text-gray-500 dark:text-gray-400">
                        <thead class="bg-gray-50 text-xs font-semibold uppercase text-gray-700 dark:bg-gray-800 dark:text-gray-300">
                            <tr>
                                <th class="px-4 py-3">Material</th>
                                <th class="px-4 py-3">Quantity</th>
                                <th class="px-4 py-3">Unit</th>
                                <th class="px-4 py-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="items-table-body" class="divide-y divide-gray-150 dark:divide-gray-800">
                            <!-- Dynamic Rows -->
                            <tr id="row-0">
                                <td class="px-4 py-3">
                                    <select name="items[0][material_id]" required onchange="updateRowUnit(0, this)" class="block w-full rounded-lg border-gray-300 dark:bg-gray-800 text-sm focus:ring-indigo-500 focus:border-indigo-500">
                                        <option value="">Pilih Material...</option>
                                        @foreach($materials as $material)
                                            <option value="{{ $material->id }}" data-unit="{{ $material->unit }}">{{ $material->name }} ({{ $material->code }})</option>
                                        @endforeach
                                    </select>
                                </td>
                                <td class="px-4 py-3">
                                    <input type="number" name="items[0][quantity]" step="0.0001" min="0.0001" required placeholder="0.0"
                                        class="block w-full rounded-lg border-gray-300 dark:bg-gray-800 text-sm focus:ring-indigo-500 focus:border-indigo-500">
                                </td>
                                <td class="px-4 py-3">
                                    <input type="text" name="items[0][unit]" id="unit-0" readonly required placeholder="Satuan"
                                        class="block w-full rounded-lg border-gray-300 bg-gray-50 dark:bg-gray-900 text-sm text-gray-500">
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <button type="button" onclick="removeRow(0)" class="text-red-500 hover:text-red-700">✕</button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Submit -->
            <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-100 dark:border-gray-800">
                <a href="{{ route('super-admin.formulas.index') }}" class="rounded-xl border border-gray-300 px-5 py-2.5 text-sm font-semibold text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-800 transition">
                    Batal
                </a>
                <button type="submit" class="rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white shadow hover:bg-indigo-500 transition">
                    Buat Formula
                </button>
            </div>
        </form>
    </div>
</div>

<script>
let rowIndex = 1;

function addRow() {
    const tableBody = document.getElementById('items-table-body');
    const newRow = document.createElement('tr');
    newRow.id = `row-${rowIndex}`;
    newRow.innerHTML = `
        <td class="px-4 py-3">
            <select name="items[${rowIndex}][material_id]" required onchange="updateRowUnit(${rowIndex}, this)" class="block w-full rounded-lg border-gray-300 dark:bg-gray-800 text-sm focus:ring-indigo-500 focus:border-indigo-500">
                <option value="">Pilih Material...</option>
                @foreach($materials as $material)
                    <option value="{{ $material->id }}" data-unit="{{ $material->unit }}">{{ $material->name }} ({{ $material->code }})</option>
                @endforeach
            </select>
        </td>
        <td class="px-4 py-3">
            <input type="number" name="items[${rowIndex}][quantity]" step="0.0001" min="0.0001" required placeholder="0.0"
                class="block w-full rounded-lg border-gray-300 dark:bg-gray-800 text-sm focus:ring-indigo-500 focus:border-indigo-500">
        </td>
        <td class="px-4 py-3">
            <input type="text" name="items[${rowIndex}][unit]" id="unit-${rowIndex}" readonly required placeholder="Satuan"
                class="block w-full rounded-lg border-gray-300 bg-gray-50 dark:bg-gray-900 text-sm text-gray-500">
        </td>
        <td class="px-4 py-3 text-right">
            <button type="button" onclick="removeRow(${rowIndex})" class="text-red-500 hover:text-red-700">✕</button>
        </td>
    `;
    tableBody.appendChild(newRow);
    rowIndex++;
}

function removeRow(index) {
    const row = document.getElementById(`row-${index}`);
    if (document.querySelectorAll('#items-table-body tr').length > 1) {
        row.remove();
    } else {
        alert('Minimal harus ada satu item material.');
    }
}

function updateRowUnit(index, selectEl) {
    const selectedOption = selectEl.options[selectEl.selectedIndex];
    const unitInput = document.getElementById(`unit-${index}`);
    unitInput.value = selectedOption.dataset.unit || '';
}
</script>
@endsection
