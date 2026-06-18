@extends('layouts.app')

@section('title', 'Proses Return Material')

@section('breadcrumb')
<li class="inline-flex items-center">
    <svg class="h-6 w-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/></svg>
    <a href="{{ route('qc.return-material.index') }}" class="ml-1 text-sm font-medium text-gray-700 hover:text-indigo-600 dark:text-gray-400 dark:hover:text-white md:ml-2">Return Material</a>
</li>
<li class="inline-flex items-center">
    <svg class="h-6 w-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/></svg>
    <span class="ml-1 text-sm font-medium text-gray-500 dark:text-gray-400 md:ml-2">Proses</span>
</li>
@endsection

@section('content')
<div class="space-y-6">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-gray-900 dark:text-white">Proses Otorisasi Return</h1>
            <p class="text-sm text-gray-500 dark:text-gray-400">Verifikasi kelayakan material lapangan yang dikembalikan untuk diserap kembali ke gudang.</p>
        </div>
        <a href="{{ route('qc.return-material.index') }}" class="rounded-xl border border-gray-300 bg-white px-4 py-2.5 text-sm font-semibold text-gray-700 hover:bg-gray-50 transition dark:bg-gray-800 dark:text-gray-300 dark:border-gray-700 dark:hover:bg-gray-700">
            Kembali
        </a>
    </div>

    <!-- Stepper / Status -->
    <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-800 dark:bg-gray-900 flex justify-between items-center">
        <div>
            <span class="text-xs font-semibold text-gray-400 uppercase tracking-wide">Status Dokumen</span>
            <div class="mt-1 flex items-center gap-2">
                <span class="h-2.5 w-2.5 rounded-full {{ $assemblyReturn->status === 'draft' ? 'bg-amber-500' : ($assemblyReturn->status === 'approved' ? 'bg-emerald-500' : 'bg-red-500') }}"></span>
                <span class="text-sm font-bold text-gray-900 dark:text-white capitalize">{{ $assemblyReturn->status }}</span>
            </div>
        </div>
        <div>
            <span class="text-xs font-semibold text-gray-400 uppercase tracking-wide">Operator Pengirim</span>
            <div class="text-sm font-bold text-gray-900 dark:text-white mt-1">{{ $assemblyReturn->creator->name ?? 'Operator' }}</div>
        </div>
        <div>
            <span class="text-xs font-semibold text-gray-400 uppercase tracking-wide">Nomor AWO Asal</span>
            <div class="text-sm font-bold text-gray-950 dark:text-white mt-1 font-mono">{{ $assemblyReturn->workOrder->document_number }}</div>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        <!-- Details & Component Breakdown -->
        <div class="lg:col-span-2 space-y-6">
            <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-800 dark:bg-gray-900">
                <h3 class="text-base font-bold text-gray-900 dark:text-white mb-4">Informasi Pengembalian</h3>
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <span class="text-xs text-gray-400">Nomor Return</span>
                        <div class="text-sm font-bold text-gray-900 dark:text-white mt-0.5 font-mono">{{ $assemblyReturn->document_number }}</div>
                    </div>
                    <div>
                        <span class="text-xs text-gray-400">Tanggal Pengembalian</span>
                        <div class="text-sm font-bold text-gray-900 dark:text-white mt-0.5">{{ $assemblyReturn->return_date->format('d F Y') }}</div>
                    </div>
                    <div class="sm:col-span-2">
                        <span class="text-xs text-gray-400">Alasan Pengembalian</span>
                        <p class="text-sm text-gray-800 dark:text-gray-250 mt-1 font-semibold">{{ $assemblyReturn->reason }}</p>
                    </div>
                </div>
            </div>

            <!-- Items list -->
            <div class="rounded-2xl border border-gray-200 bg-white shadow-sm dark:border-gray-800 dark:bg-gray-900 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-800">
                    <h3 class="text-base font-bold text-gray-900 dark:text-white">Daftar Item Material Pengembalian</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm text-gray-500 dark:text-gray-400">
                        <thead class="bg-gray-50 text-xs font-semibold uppercase text-gray-700 dark:bg-gray-800 dark:text-gray-300">
                            <tr>
                                <th class="px-6 py-3">Material</th>
                                <th class="px-6 py-3">Lokasi Gudang Penerima</th>
                                <th class="px-6 py-3 text-right">Kuantitas</th>
                                <th class="px-6 py-3 text-center">Kondisi</th>
                                <th class="px-6 py-3">Keterangan Item</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
                            @foreach($assemblyReturn->items as $item)
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/40">
                                <td class="px-6 py-4">
                                    <div class="text-sm font-semibold text-gray-900 dark:text-white">{{ $item->material->name }}</div>
                                    <div class="text-xs font-mono text-gray-450">{{ $item->material->code }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-sm text-gray-900 dark:text-white">{{ $item->location->name }}</div>
                                    <div class="text-xs text-gray-405 font-mono">{{ $item->location->code }}</div>
                                </td>
                                <td class="px-6 py-4 text-right font-bold text-gray-900 dark:text-white">
                                    {{ number_format($item->quantity, 4) }} {{ $item->unit }}
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <span class="inline-flex rounded-full px-2 py-0.5 text-[10px] font-semibold {{ $item->condition === 'good' ? 'bg-emerald-50 text-emerald-700 border-emerald-250' : 'bg-red-50 text-red-700 border-red-255' }} border uppercase">
                                        {{ $item->condition }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-xs italic">
                                    {{ $item->notes ?? '-' }}
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Decision Box -->
        <div class="space-y-6">
            <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-800 dark:bg-gray-900">
                <h3 class="text-sm font-bold text-gray-900 dark:text-white mb-4">Keputusan QC (Return)</h3>

                @if($assemblyReturn->status === 'draft')
                <div class="space-y-4">
                    <div class="rounded-xl bg-gray-50 p-4 dark:bg-gray-950 text-xs text-gray-500">
                        <p class="font-medium text-gray-700 dark:text-gray-300">Catatan Return:</p>
                        <p class="mt-1">Menyetujui return akan menginstruksikan sistem untuk **menambahkan kuantitas stok** material di atas ke lokasi gudang penerima masing-masing.</p>
                    </div>

                    <form action="{{ route('qc.return-material.approve', $assemblyReturn->id) }}" method="POST">
                        @csrf
                        <button type="submit" onclick="return confirm('Setujui pengembalian material ini dan sesuaikan stok gudang?')" 
                            class="w-full flex justify-center items-center rounded-xl bg-emerald-600 px-4 py-3 text-sm font-semibold text-white shadow hover:bg-emerald-500 transition">
                            Setujui & Tambah Stok
                        </button>
                    </form>

                    <div class="border-t border-gray-100 dark:border-gray-800 pt-4">
                        <button type="button" onclick="document.getElementById('reject-return-container').classList.toggle('hidden')" 
                            class="w-full flex justify-center items-center rounded-xl border border-red-200 bg-red-50 px-4 py-2 text-sm font-semibold text-red-700 hover:bg-red-100 transition dark:bg-red-950/20 dark:text-red-400">
                            Tolak Pengembalian
                        </button>

                        <div id="reject-return-container" class="hidden mt-3 space-y-3">
                            <form action="{{ route('qc.return-material.reject', $assemblyReturn->id) }}" method="POST">
                                @csrf
                                <label for="rejection_note" class="block text-xs font-semibold text-gray-650 dark:text-gray-400">Alasan Penolakan</label>
                                <textarea name="rejection_note" id="rejection_note" rows="3" required placeholder="Masukkan alasan penolakan..."
                                    class="mt-1 block w-full rounded-xl border-gray-300 bg-gray-50 dark:bg-gray-850 dark:border-gray-700 text-gray-900 dark:text-white px-3 py-2 text-xs focus:border-red-500 focus:ring-red-500"></textarea>
                                <button type="submit" class="mt-2 w-full flex justify-center items-center rounded-xl bg-red-650 px-4 py-2 text-xs font-semibold text-white shadow hover:bg-red-700 transition">
                                    Kirim Penolakan
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                @else
                <div class="rounded-xl p-4 text-center border {{ $assemblyReturn->status === 'approved' ? 'bg-emerald-50 text-emerald-800 border-emerald-200 dark:bg-emerald-950/20' : 'bg-red-50 text-red-850 border-red-200 dark:bg-red-950/20' }}">
                    <p class="text-xs font-semibold uppercase tracking-wider">Keputusan Telah Diambil</p>
                    <p class="text-sm font-bold mt-1">Status: {{ strtoupper($assemblyReturn->status) }}</p>
                    <p class="text-[10px] mt-2">Diverifikasi oleh: {{ $assemblyReturn->approver->name ?? '-' }}</p>
                    @if($assemblyReturn->approved_at)
                    <p class="text-[9px] text-gray-400">{{ $assemblyReturn->approved_at->format('d/m/Y H:i') }}</p>
                    @endif
                    @if($assemblyReturn->rejection_note)
                    <div class="mt-3 pt-3 border-t border-red-200/50 text-left">
                        <span class="text-[10px] font-bold text-red-900 dark:text-red-400 block">Alasan Penolakan:</span>
                        <p class="text-xs text-red-750 dark:text-red-300 mt-0.5 italic">"{{ $assemblyReturn->rejection_note }}"</p>
                    </div>
                    @endif
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
