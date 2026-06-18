@extends('layouts.app')

@section('title', 'Buat Return Material')

@section('breadcrumb')
<li class="inline-flex items-center">
    <svg class="h-6 w-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/></svg>
    <a href="{{ route('operator.return-material.index') }}" class="ml-1 text-sm font-medium text-gray-700 hover:text-indigo-600 dark:text-gray-400 dark:hover:text-white md:ml-2">Return</a>
</li>
<li class="inline-flex items-center">
    <svg class="h-6 w-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/></svg>
    <span class="ml-1 text-sm font-medium text-gray-500 dark:text-gray-400 md:ml-2">Buat</span>
</li>
@endsection

@section('content')
<div class="space-y-6 max-w-6xl">
    <div>
        <h1 class="text-2xl font-bold tracking-tight text-gray-900 dark:text-white">Ajukan Pengembalian Material</h1>
        <p class="text-sm text-gray-500 dark:text-gray-400">Buat dokumen return untuk mengembalikan kelebihan bahan baku perakitan kembali ke gudang asal.</p>
    </div>

    <form action="{{ route('operator.return-material.store') }}" method="POST" class="space-y-6">
        @csrf

        <!-- Header Info Card -->
        <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-800 dark:bg-gray-900 space-y-4">
            <h2 class="text-base font-bold text-gray-900 dark:text-white">Detail Dokumen Return</h2>
            
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                <div>
                    <label for="document_number" class="block text-sm font-semibold text-gray-700 dark:text-gray-300">Nomor Return</label>
                    <input type="text" name="document_number" id="document_number" value="{{ $docNumber }}" readonly
                        class="mt-1.5 block w-full rounded-xl border-gray-300 bg-gray-100 text-gray-600 dark:bg-gray-850 dark:border-gray-700 dark:text-gray-450 px-4 py-2.5 text-sm font-mono font-bold">
                </div>
                <div>
                    <label for="assembly_work_order_id" class="block text-sm font-semibold text-gray-700 dark:text-gray-300">Pilih AWO Asal</label>
                    <select name="assembly_work_order_id" id="assembly_work_order_id" required
                        class="mt-1.5 block w-full rounded-xl border-gray-300 bg-gray-50 dark:bg-gray-850 dark:border-gray-700 text-gray-900 dark:text-white px-4 py-2.5 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="">-- Pilih Work Order --</option>
                        @foreach($workOrders as $wo)
                            <option value="{{ $wo->id }}">{{ $wo->document_number }} — {{ $wo->bom->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="return_date" class="block text-sm font-semibold text-gray-700 dark:text-gray-300">Tanggal Pengembalian</label>
                    <input type="date" name="return_date" id="return_date" value="{{ date('Y-m-d') }}" required
                        class="mt-1.5 block w-full rounded-xl border-gray-300 bg-gray-50 dark:bg-gray-850 dark:border-gray-700 text-gray-900 dark:text-white px-4 py-2.5 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                </div>
            </div>

            <div>
                <label for="reason" class="block text-sm font-semibold text-gray-700 dark:text-gray-300">Alasan Pengembalian</label>
                <textarea name="reason" id="reason" rows="3" required placeholder="Contoh: Sisa material kayu 2 lembar tidak terpakai saat perakitan meja..."
                    class="mt-1.5 block w-full rounded-xl border-gray-300 bg-gray-50 dark:bg-gray-850 dark:border-gray-700 text-gray-900 dark:text-white px-4 py-2.5 text-sm focus:border-indigo-500 focus:ring-indigo-500"></textarea>
            </div>
        </div>

        <!-- Dynamic Items Card -->
        <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-800 dark:bg-gray-900 space-y-4">
            <div class="flex items-center justify-between">
                <h2 class="text-base font-bold text-gray-900 dark:text-white">Daftar Item Material</h2>
                <button type="button" onclick="addRow()" 
                    class="inline-flex items-center gap-2 rounded-xl bg-gray-900 px-4 py-2 text-xs font-semibold text-white hover:bg-gray-800 dark:bg-slate-800 dark:hover:bg-slate-700 transition">
                    + Tambah Item
                </button>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm" id="items-table">
                    <thead class="text-xs font-semibold uppercase text-gray-400">
                        <tr>
                            <th class="pb-3 pr-4 w-1/3">Material</th>
                            <th class="pb-3 pr-4 w-1/4">Gudang Penerima</th>
                            <th class="pb-3 pr-4 w-20">Kuantitas</th>
                            <th class="pb-3 pr-4 w-20">Satuan</th>
                            <th class="pb-3 pr-4 w-28">Kondisi</th>
                            <th class="pb-3 pr-4 w-40">Keterangan</th>
                            <th class="pb-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-850" id="items-tbody">
                        {{-- Row template will be inserted here --}}
                    </tbody>
                </table>
            </div>
        </div>

        <div class="flex justify-end gap-3">
            <a href="{{ route('operator.return-material.index') }}" class="rounded-xl border border-gray-300 bg-white px-5 py-2.5 text-sm font-semibold text-gray-700 hover:bg-gray-50 transition dark:bg-gray-800 dark:text-gray-300 dark:border-gray-700 dark:hover:bg-gray-700">
                Batal
            </a>
            <button type="submit" class="rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white shadow hover:bg-indigo-500 transition">
                Ajukan Return
            </button>
        </div>
    </form>
</div>

@push('scripts')
<script>
let rowIndex = 0;

// Pass materials and locations list safely from PHP to JS
const materials = @json($materials);
const locations = @json($locations);

function addRow() {
    const tbody = document.getElementById('items-tbody');
    
    // Create material options HTML
    let materialOptions = '<option value="">-- Pilih Material --</option>';
    materials.forEach(m => {
        materialOptions += `<option value="${m.id}" data-unit="${m.unit || 'Unit'}">${m.name} (${m.code})</option>`;
    });

    // Create location options HTML
    let locationOptions = '<option value="">-- Pilih Lokasi --</option>';
    locations.forEach(l => {
        locationOptions += `<option value="${l.id}">${l.name} (${l.code})</option>`;
    });

    const html = `
        <tr id="row-${rowIndex}" class="hover:bg-gray-50/20">
            <td class="py-3 pr-4">
                <select name="items[${rowIndex}][material_id]" required onchange="updateRowUnit(${rowIndex}, this)"
                    class="block w-full rounded-xl border-gray-300 bg-gray-50 dark:bg-gray-850 dark:border-gray-700 text-gray-900 dark:text-white px-3 py-2 text-xs focus:border-indigo-500 focus:ring-indigo-500">
                    ${materialOptions}
                </select>
            </td>
            <td class="py-3 pr-4">
                <select name="items[${rowIndex}][location_id]" required
                    class="block w-full rounded-xl border-gray-300 bg-gray-50 dark:bg-gray-850 dark:border-gray-700 text-gray-900 dark:text-white px-3 py-2 text-xs focus:border-indigo-500 focus:ring-indigo-500">
                    ${locationOptions}
                </select>
            </td>
            <td class="py-3 pr-4">
                <input type="number" step="0.0001" min="0.0001" name="items[${rowIndex}][quantity]" required placeholder="0.00"
                    class="block w-full rounded-xl border-gray-300 bg-gray-50 dark:bg-gray-850 dark:border-gray-700 text-gray-900 dark:text-white px-3 py-2 text-xs focus:border-indigo-500 focus:ring-indigo-500 text-right">
            </td>
            <td class="py-3 pr-4">
                <input type="text" name="items[${rowIndex}][unit]" id="unit-input-${rowIndex}" readonly placeholder="Satuan"
                    class="block w-full rounded-xl border-gray-300 bg-gray-100 dark:bg-gray-800 dark:border-gray-700 text-gray-550 dark:text-gray-400 px-3 py-2 text-xs font-semibold">
            </td>
            <td class="py-3 pr-4">
                <select name="items[${rowIndex}][condition]" required
                    class="block w-full rounded-xl border-gray-300 bg-gray-50 dark:bg-gray-850 dark:border-gray-700 text-gray-900 dark:text-white px-3 py-2 text-xs focus:border-indigo-500 focus:ring-indigo-500">
                    <option value="good">Good (Bagus)</option>
                    <option value="damaged">Damaged (Cacat/Sisa)</option>
                </select>
            </td>
            <td class="py-3 pr-4">
                <input type="text" name="items[${rowIndex}][notes]" placeholder="Keterangan..."
                    class="block w-full rounded-xl border-gray-300 bg-gray-50 dark:bg-gray-850 dark:border-gray-700 text-gray-900 dark:text-white px-3 py-2 text-xs focus:border-indigo-500 focus:ring-indigo-500">
            </td>
            <td class="py-3 text-right">
                <button type="button" onclick="removeRow(${rowIndex})" class="rounded-lg bg-red-50 hover:bg-red-100 p-2 text-red-650 transition dark:bg-red-950/20 dark:text-red-400">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                    </svg>
                </button>
            </td>
        </tr>
    `;
    
    tbody.insertAdjacentHTML('beforeend', html);
    rowIndex++;
}

function removeRow(idx) {
    const row = document.getElementById(`row-${idx}`);
    if (row) row.remove();
}

function updateRowUnit(idx, selectEl) {
    const selectedOption = selectEl.options[selectEl.selectedIndex];
    const unit = selectedOption.getAttribute('data-unit') || '';
    document.getElementById(`unit-input-${idx}`).value = unit;
}

// Add the initial row automatically
document.addEventListener('DOMContentLoaded', function() {
    addRow();
});
</script>
@endpush
@endsection
