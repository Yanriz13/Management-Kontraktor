@extends('layouts.app')

@section('title', 'Edit BOM')

@section('breadcrumb')
<li class="inline-flex items-center">
    <svg class="h-6 w-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/></svg>
    <a href="{{ route('engineer.bom.index') }}" class="ml-1 text-sm font-medium text-gray-700 hover:text-indigo-600 dark:text-gray-400 dark:hover:text-white md:ml-2">BOM</a>
</li>
<li class="inline-flex items-center">
    <svg class="h-6 w-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/></svg>
    <span class="ml-1 text-sm font-medium text-gray-500 dark:text-gray-400 md:ml-2">Edit</span>
</li>
@endsection

@section('content')
<div class="max-w-5xl mx-auto space-y-6">
    <div>
        <h1 class="text-2xl font-bold tracking-tight text-gray-900 dark:text-white">Edit Bill of Material (BOM)</h1>
        <p class="text-sm text-gray-500 dark:text-gray-400">Modifikasi parameter resep perakitan unit modular.</p>
    </div>

    <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-800 dark:bg-gray-900">
        <form action="{{ route('engineer.bom.update', $bom->id) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 gap-6 sm:grid-cols-3">
                <!-- Code -->
                <div>
                    <label class="block text-sm font-semibold text-gray-400 dark:text-gray-500">Kode BOM (ReadOnly)</label>
                    <input type="text" value="{{ $bom->code }}" readonly
                        class="mt-1 block w-full rounded-xl border-gray-300 bg-gray-50 dark:bg-gray-900 dark:border-gray-800 text-gray-500 px-4 py-2.5 text-sm">
                </div>

                <!-- Name -->
                <div>
                    <label for="name" class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Nama Definisi BOM</label>
                    <input type="text" name="name" id="name" required value="{{ old('name', $bom->name) }}"
                        class="mt-1 block w-full rounded-xl border-gray-300 dark:bg-gray-800 dark:border-gray-700 text-gray-900 dark:text-white px-4 py-2.5 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <!-- Version -->
                <div>
                    <label for="version" class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Versi Dokumen</label>
                    <input type="text" name="version" id="version" required value="{{ old('version', $bom->version) }}"
                        class="mt-1 block w-full rounded-xl border-gray-300 dark:bg-gray-800 dark:border-gray-700 text-gray-900 dark:text-white px-4 py-2.5 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                </div>
            </div>

            <div class="grid grid-cols-1 gap-6 sm:grid-cols-3">
                <!-- Product Name -->
                <div>
                    <label for="product_name" class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Nama Produk Perakitan (Output)</label>
                    <input type="text" name="product_name" id="product_name" required value="{{ old('product_name', $bom->product_name) }}"
                        class="mt-1 block w-full rounded-xl border-gray-300 dark:bg-gray-800 dark:border-gray-700 text-gray-900 dark:text-white px-4 py-2.5 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <!-- Product Quantity -->
                <div>
                    <label for="product_quantity" class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Kuantitas Output</label>
                    <input type="number" name="product_quantity" id="product_quantity" step="0.0001" min="0.0001" required value="{{ old('product_quantity', $bom->product_quantity) }}"
                        class="mt-1 block w-full rounded-xl border-gray-300 dark:bg-gray-800 dark:border-gray-700 text-gray-900 dark:text-white px-4 py-2.5 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <!-- Product Unit -->
                <div>
                    <label for="product_unit" class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Satuan Output</label>
                    <input type="text" name="product_unit" id="product_unit" required value="{{ old('product_unit', $bom->product_unit) }}"
                        class="mt-1 block w-full rounded-xl border-gray-300 dark:bg-gray-800 dark:border-gray-700 text-gray-900 dark:text-white px-4 py-2.5 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                </div>
            </div>

            <!-- Description -->
            <div>
                <label for="description" class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Keterangan / Notes</label>
                <textarea name="description" id="description" rows="2"
                    class="mt-1 block w-full rounded-xl border-gray-300 dark:bg-gray-800 dark:border-gray-700 text-gray-900 dark:text-white px-4 py-2.5 text-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('description', $bom->description) }}</textarea>
            </div>

            <!-- BOM Items Table -->
            <div>
                <div class="mb-3 flex items-center justify-between">
                    <h3 class="text-sm font-bold text-gray-900 dark:text-white">Daftar Bahan Baku / Komponen (BOM Items)</h3>
                    <button type="button" onclick="addRow()" class="inline-flex items-center gap-1.5 rounded-lg bg-indigo-50 px-3 py-1.5 text-xs font-semibold text-indigo-700 hover:bg-indigo-100 transition dark:bg-indigo-950/40 dark:text-indigo-400">
                        + Tambah Item
                    </button>
                </div>

                <div class="overflow-x-auto rounded-xl border border-gray-250/60 dark:border-gray-800">
                    <table class="w-full text-left text-sm text-gray-500 dark:text-gray-400">
                        <thead class="bg-gray-50 text-xs font-semibold uppercase text-gray-700 dark:bg-gray-800 dark:text-gray-300">
                            <tr>
                                <th class="px-4 py-3">Material</th>
                                <th class="px-4 py-3">Kebutuhan (Kuantitas)</th>
                                <th class="px-4 py-3">Satuan</th>
                                <th class="px-4 py-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="items-table-body" class="divide-y divide-gray-150 dark:divide-gray-800">
                            @foreach($bom->items as $index => $item)
                            <tr id="row-{{ $index }}">
                                <td class="px-4 py-3">
                                    <select name="items[{{ $index }}][material_id]" required onchange="updateRowUnit({{ $index }}, this)" class="block w-full rounded-lg border-gray-300 dark:bg-gray-800 text-sm focus:ring-indigo-500 focus:border-indigo-500">
                                        <option value="">Pilih Material...</option>
                                        @foreach($materials as $material)
                                            <option value="{{ $material->id }}" data-unit="{{ $material->unit }}" {{ $item->material_id == $material->id ? 'selected' : '' }}>{{ $material->name }} ({{ $material->code }})</option>
                                        @endforeach
                                    </select>
                                </td>
                                <td class="px-4 py-3">
                                    <input type="number" name="items[{{ $index }}][quantity]" step="0.0001" min="0.0001" required value="{{ $item->quantity }}"
                                        class="block w-full rounded-lg border-gray-300 dark:bg-gray-800 text-sm focus:ring-indigo-500 focus:border-indigo-500">
                                </td>
                                <td class="px-4 py-3">
                                    <input type="text" name="items[{{ $index }}][unit]" id="unit-{{ $index }}" readonly required value="{{ $item->unit }}"
                                        class="block w-full rounded-lg border-gray-300 bg-gray-50 dark:bg-gray-900 text-sm text-gray-500">
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <button type="button" onclick="removeRow({{ $index }})" class="text-red-500 hover:text-red-700">✕</button>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Submit -->
            <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-100 dark:border-gray-800">
                <a href="{{ route('engineer.bom.index') }}" class="rounded-xl border border-gray-300 px-5 py-2.5 text-sm font-semibold text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-800 transition">
                    Batal
                </a>
                <button type="submit" class="rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white shadow hover:bg-indigo-500 transition">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

<script>
let rowIndex = {{ $bom->items->count() }};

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
