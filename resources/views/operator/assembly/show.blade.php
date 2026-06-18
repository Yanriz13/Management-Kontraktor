@extends('layouts.app')

@section('title', 'Lembar Kerja Perakitan')

@section('breadcrumb')
<li class="inline-flex items-center">
    <svg class="h-6 w-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/></svg>
    <a href="{{ route('operator.assembly.index') }}" class="ml-1 text-sm font-medium text-gray-700 hover:text-indigo-600 dark:text-gray-400 dark:hover:text-white md:ml-2">Assembly</a>
</li>
<li class="inline-flex items-center">
    <svg class="h-6 w-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/></svg>
    <span class="ml-1 text-sm font-medium text-gray-500 dark:text-gray-400 md:ml-2">{{ $assemblyWorkOrder->document_number }}</span>
</li>
@endsection

@section('content')
<div class="space-y-6">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-gray-900 dark:text-white">Lembar Kerja Lapangan</h1>
            <p class="text-sm text-gray-500 dark:text-gray-400">Verifikasi fisik komponen, lakukan pengambilan stok di lokasi, dan laporkan kuantitas akhir.</p>
        </div>
        <a href="{{ route('operator.assembly.index') }}" class="rounded-xl border border-gray-300 bg-white px-4 py-2.5 text-sm font-semibold text-gray-700 hover:bg-gray-50 transition dark:bg-gray-800 dark:text-gray-300 dark:border-gray-700 dark:hover:bg-gray-700">
            Kembali
        </a>
    </div>

    <!-- Stepper / Progress status tracking -->
    <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-800 dark:bg-gray-900 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <span class="text-xs font-semibold text-gray-400 uppercase tracking-wide">Status Perakitan</span>
            <div class="mt-1 flex items-center gap-2">
                <span class="h-2.5 w-2.5 rounded-full {{ 
                    $assemblyWorkOrder->status === 'completed' ? 'bg-emerald-500' : (
                    $assemblyWorkOrder->status === 'in_progress' ? 'bg-blue-500' : 'bg-indigo-500'
                ) }}"></span>
                <span class="text-sm font-bold text-gray-900 dark:text-white capitalize">
                    {{ $assemblyWorkOrder->status === 'approved' ? 'Siap Dikerjakan' : str_replace('_', ' ', $assemblyWorkOrder->status) }}
                </span>
            </div>
        </div>
        <div>
            <span class="text-xs font-semibold text-gray-400 uppercase tracking-wide">Tanggal Rencana</span>
            <div class="text-sm font-bold text-gray-950 dark:text-white mt-1">{{ $assemblyWorkOrder->planned_date->format('d/m/Y') }}</div>
        </div>
        <div>
            <span class="text-xs font-semibold text-gray-400 uppercase tracking-wide">Estimasi Output</span>
            <div class="text-sm font-bold text-indigo-650 dark:text-indigo-400 mt-1">
                {{ number_format($assemblyWorkOrder->planned_quantity, 2) }} {{ $assemblyWorkOrder->bom->product_unit }}
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        <!-- Components Required -->
        <div class="lg:col-span-2 space-y-6">
            <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-800 dark:bg-gray-900">
                <h3 class="text-base font-bold text-gray-900 dark:text-white mb-4">Informasi Dokumen AWO</h3>
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <span class="text-xs text-gray-400">Nomor Dokumen</span>
                        <div class="text-sm font-bold text-gray-900 dark:text-white mt-0.5 font-mono">{{ $assemblyWorkOrder->document_number }}</div>
                    </div>
                    <div>
                        <span class="text-xs text-gray-400">Model Perakitan BOM</span>
                        <div class="text-sm font-bold text-gray-900 dark:text-white mt-0.5">{{ $assemblyWorkOrder->bom->name }}</div>
                    </div>
                    @if($assemblyWorkOrder->notes)
                    <div class="sm:col-span-2 mt-2 pt-2 border-t border-gray-50 dark:border-gray-800">
                        <span class="text-xs text-gray-400">Catatan Estimator</span>
                        <p class="text-sm text-gray-750 dark:text-gray-300 mt-1">{{ $assemblyWorkOrder->notes }}</p>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Material breakdown table -->
            <div class="rounded-2xl border border-gray-200 bg-white shadow-sm dark:border-gray-800 dark:bg-gray-900 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-800">
                    <h3 class="text-base font-bold text-gray-900 dark:text-white">Bahan Baku yang Harus Diambil</h3>
                    <p class="text-xs text-gray-500 mt-0.5">Silakan ambil material di lokasi stock berikut sesuai dengan kuantitas yang dibutuhkan.</p>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm text-gray-500 dark:text-gray-400">
                        <thead class="bg-gray-50 text-xs font-semibold uppercase text-gray-700 dark:bg-gray-800 dark:text-gray-300">
                            <tr>
                                <th class="px-6 py-3">Nama Material</th>
                                <th class="px-6 py-3">Lokasi Gudang</th>
                                <th class="px-6 py-3 text-right">Kebutuhan (Planned)</th>
                                <th class="px-6 py-3 text-right">Kuantitas Aktual</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
                            @foreach($assemblyWorkOrder->items as $item)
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
                                    {{ number_format($item->planned_quantity, 4) }} {{ $item->unit }}
                                </td>
                                <td class="px-6 py-4 text-right">
                                    @if($assemblyWorkOrder->status === 'completed')
                                        <span class="font-bold text-gray-950 dark:text-white">
                                            {{ number_format($item->actual_quantity ?? $item->planned_quantity, 4) }} {{ $item->unit }}
                                        </span>
                                    @else
                                        <span class="text-xs text-gray-400 italic">Belum dikerjakan</span>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Action Box -->
        <div class="space-y-6">
            <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-800 dark:bg-gray-900">
                <h3 class="text-sm font-bold text-gray-900 dark:text-white mb-4">Pengendalian Lembar Kerja</h3>

                {{-- DRAFT / PENDING (Not possible here as routes prevent draft operator access, but safe fallback) --}}
                @if($assemblyWorkOrder->status === 'approved')
                    <div class="space-y-4">
                        <div class="rounded-xl bg-gray-50 p-4 dark:bg-gray-950 text-xs text-gray-500">
                            <p class="font-bold text-gray-700 dark:text-gray-300">Siap untuk Perakitan:</p>
                            <p class="mt-1">Menekan tombol di bawah akan mencatat Anda sebagai **Operator Perakitan** untuk AWO ini dan mengubah statusnya menjadi **In Progress**.</p>
                        </div>
                        <form action="{{ route('operator.assembly.start', $assemblyWorkOrder->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="w-full flex justify-center items-center rounded-xl bg-indigo-600 px-4 py-3 text-sm font-semibold text-white shadow hover:bg-indigo-500 transition">
                                Mulai Perakitan
                            </button>
                        </form>
                    </div>

                {{-- IN PROGRESS --}}
                @elseif($assemblyWorkOrder->status === 'in_progress')
                    <form action="{{ route('operator.assembly.complete', $assemblyWorkOrder->id) }}" method="POST" class="space-y-4">
                        @csrf
                        <div class="rounded-xl bg-gray-50 p-4 dark:bg-gray-950 text-xs text-gray-500">
                            <p class="font-bold text-gray-700 dark:text-gray-300">Konfirmasi Penyelesaian:</p>
                            <p class="mt-1">Silakan masukkan jumlah unit modular **Meja / Produk** aktual yang berhasil Anda rakit di lapangan.</p>
                        </div>

                        <div>
                            <label for="actual_quantity" class="block text-xs font-semibold text-gray-750 dark:text-gray-350">Jumlah Unit Aktual Hasil Perakitan</label>
                            <div class="mt-1.5 relative rounded-xl shadow-sm">
                                <input type="number" step="0.0001" name="actual_quantity" id="actual_quantity" min="0" value="{{ $assemblyWorkOrder->planned_quantity }}" required
                                    class="block w-full rounded-xl border-gray-300 bg-gray-50 dark:bg-gray-850 dark:border-gray-700 text-gray-900 dark:text-white px-4 py-2.5 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <div class="absolute inset-y-0 right-0 flex items-center pr-4">
                                    <span class="text-xs text-gray-400 font-bold">{{ $assemblyWorkOrder->bom->product_unit }}</span>
                                </div>
                            </div>
                        </div>

                        <button type="submit" class="w-full flex justify-center items-center rounded-xl bg-emerald-600 px-4 py-3 text-sm font-semibold text-white shadow hover:bg-emerald-500 transition">
                            Selesaikan Perakitan
                        </button>
                    </form>

                {{-- COMPLETED --}}
                @else
                    <div class="rounded-xl p-4 text-center border bg-emerald-50 text-emerald-800 border-emerald-250 dark:bg-emerald-950/20">
                        <p class="text-xs font-semibold uppercase tracking-wider">Perakitan Selesai</p>
                        <p class="text-sm font-bold mt-1">Status: COMPLETED</p>
                        <div class="mt-3 pt-3 border-t border-emerald-200/50 text-left text-xs space-y-1">
                            <p><strong>Operator:</strong> {{ $assemblyWorkOrder->operator->name ?? '-' }}</p>
                            <p><strong>Tanggal Selesai:</strong> {{ $assemblyWorkOrder->completed_at ? $assemblyWorkOrder->completed_at->format('d/m/Y H:i') : '-' }}</p>
                            <p><strong>Hasil Perakitan:</strong> {{ number_format($assemblyWorkOrder->actual_quantity, 2) }} {{ $assemblyWorkOrder->bom->product_unit }}</p>
                        </div>
                    </div>
                @endif
            </div>

            <!-- Printable QR Card / Label -->
            <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-800 dark:bg-gray-900 flex flex-col items-center">
                <h4 class="text-xs font-bold text-gray-900 dark:text-white mb-3 w-full text-left">Label QR Perakitan</h4>
                <div class="bg-gray-50 border p-4 rounded-xl dark:bg-gray-950 dark:border-gray-800 flex flex-col items-center w-full">
                    <svg class="h-28 w-28 text-gray-800 dark:text-white" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M2 2h8v8H2V2zm2 2v4h4V4H4zm14-2h4v8h-8V2zm6 2h-4v4h4V4zM2 14h8v8H2v-8zm2 2v4h4v-4H4zm16 2h2v4h-4v-2h2v-2zm-6-4h4v2h-4v-2zm4 2h2v2h-2v-2zm-4 4h2v2h-2v-2zm4 0h2v2h-2v-2zm-4-4h2v2h-2v-2zM4 6h2v2H4V6zm14 0h2v2h-2V6zM4 18h2v2H4v-2z"/>
                    </svg>
                    <span class="text-[9px] font-mono text-gray-400 mt-2 truncate max-w-full block select-all">
                        {{ $assemblyWorkOrder->qr_code }}
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
