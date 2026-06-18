@extends('layouts.app')

@section('title', 'Detail Assembly Work Order')

@section('breadcrumb')
<li class="inline-flex items-center">
    <svg class="h-6 w-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/></svg>
    <a href="{{ route('engineer.awo.index') }}" class="ml-1 text-sm font-medium text-gray-700 hover:text-indigo-600 dark:text-gray-400 dark:hover:text-white md:ml-2">AWO</a>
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
            <h1 class="text-2xl font-bold tracking-tight text-gray-900 dark:text-white">Detail Assembly Work Order</h1>
            <p class="text-sm text-gray-500 dark:text-gray-400">Lembar kerja perakitan lapangan, QR code pelacakan, dan status manufaktur.</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('engineer.awo.index') }}" class="rounded-xl border border-gray-300 bg-white px-4 py-2.5 text-sm font-semibold text-gray-700 hover:bg-gray-50 transition dark:bg-gray-800 dark:text-gray-300 dark:border-gray-700 dark:hover:bg-gray-700">
                Kembali
            </a>
            @if($assemblyWorkOrder->status === 'draft')
            <a href="{{ route('engineer.awo.edit', $assemblyWorkOrder->id) }}" class="rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow hover:bg-indigo-500 transition">
                Edit AWO
            </a>
            @endif
        </div>
    </div>

    @if($assemblyWorkOrder->status === 'rejected')
    <div class="rounded-2xl border border-red-200 bg-red-50 p-5 dark:border-red-900/30 dark:bg-red-950/20">
        <div class="flex gap-3">
            <svg class="h-6 w-6 text-red-600 dark:text-red-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
            </svg>
            <div>
                <h3 class="text-sm font-semibold text-red-800 dark:text-red-300">Catatan Penolakan QC</h3>
                <p class="mt-1 text-sm text-red-700 dark:text-red-400">{{ $assemblyWorkOrder->rejection_note }}</p>
            </div>
        </div>
    </div>
    @endif

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        <!-- Main details -->
        <div class="lg:col-span-2 space-y-6">
            <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-800 dark:bg-gray-900">
                <h2 class="text-base font-bold text-gray-900 dark:text-white mb-4">Informasi Manufaktur</h2>
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <span class="text-xs font-medium text-gray-400">Nomor Dokumen</span>
                        <div class="text-sm font-semibold text-gray-900 dark:text-white font-mono mt-0.5">{{ $assemblyWorkOrder->document_number }}</div>
                    </div>
                    <div>
                        <span class="text-xs font-medium text-gray-400">Formula BOM</span>
                        <div class="text-sm font-semibold text-gray-900 dark:text-white mt-0.5">
                            <a href="{{ route('engineer.bom.show', $assemblyWorkOrder->bom_id) }}" class="text-indigo-600 hover:underline dark:text-indigo-400">
                                {{ $assemblyWorkOrder->bom->name }} (v{{ $assemblyWorkOrder->bom->version }})
                            </a>
                        </div>
                    </div>
                    <div>
                        <span class="text-xs font-medium text-gray-400">Kuantitas Direncanakan</span>
                        <div class="text-sm font-semibold text-gray-900 dark:text-white mt-0.5">{{ number_format($assemblyWorkOrder->planned_quantity, 2) }} {{ $assemblyWorkOrder->bom->product_unit }}</div>
                    </div>
                    <div>
                        <span class="text-xs font-medium text-gray-400">Kuantitas Aktual</span>
                        <div class="text-sm font-semibold text-gray-900 dark:text-white mt-0.5">
                            @if($assemblyWorkOrder->status === 'completed')
                                {{ number_format($assemblyWorkOrder->actual_quantity, 2) }} {{ $assemblyWorkOrder->bom->product_unit }}
                            @else
                                <span class="text-gray-400 italic">Belum Selesai</span>
                            @endif
                        </div>
                    </div>
                    <div>
                        <span class="text-xs font-medium text-gray-400">Tanggal Direncanakan</span>
                        <div class="text-sm font-semibold text-gray-900 dark:text-white mt-0.5">{{ $assemblyWorkOrder->planned_date->format('d F Y') }}</div>
                    </div>
                    <div>
                        <span class="text-xs font-medium text-gray-400">Tanggal Selesai</span>
                        <div class="text-sm font-semibold text-gray-900 dark:text-white mt-0.5">
                            {{ $assemblyWorkOrder->completed_at ? $assemblyWorkOrder->completed_at->format('d F Y H:i') : '-' }}
                        </div>
                    </div>
                </div>
                
                @if($assemblyWorkOrder->notes)
                <div class="mt-4 pt-4 border-t border-gray-100 dark:border-gray-800">
                    <span class="text-xs font-medium text-gray-400">Catatan/Keterangan</span>
                    <p class="text-sm text-gray-700 dark:text-gray-300 mt-1">{{ $assemblyWorkOrder->notes }}</p>
                </div>
                @endif
            </div>

            <!-- Material requirements list -->
            <div class="rounded-2xl border border-gray-200 bg-white shadow-sm dark:border-gray-800 dark:bg-gray-900 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-800">
                    <h2 class="text-base font-bold text-gray-900 dark:text-white">Alokasi Bahan Baku & Komponen</h2>
                    <p class="text-xs text-gray-500 mt-0.5">Komponen material yang dialokasikan dari stock location untuk perakitan.</p>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm text-gray-500 dark:text-gray-400">
                        <thead class="bg-gray-50 text-xs font-semibold uppercase text-gray-700 dark:bg-gray-800 dark:text-gray-300">
                            <tr>
                                <th class="px-6 py-3">Material</th>
                                <th class="px-6 py-3">Lokasi Stok</th>
                                <th class="px-6 py-3 text-right">Kebutuhan (Planned)</th>
                                <th class="px-6 py-3 text-right">Kuantitas Aktual</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
                            @foreach($assemblyWorkOrder->items as $item)
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/40">
                                <td class="px-6 py-4">
                                    <div class="text-sm font-semibold text-gray-900 dark:text-white">{{ $item->material->name }}</div>
                                    <div class="text-xs font-mono text-gray-400">{{ $item->material->code }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-sm text-gray-900 dark:text-white">{{ $item->location->name }}</div>
                                    <div class="text-xs text-gray-400 font-mono">{{ $item->location->code }}</div>
                                </td>
                                <td class="px-6 py-4 text-right font-semibold text-gray-900 dark:text-white">
                                    {{ number_format($item->planned_quantity, 4) }} {{ $item->unit }}
                                </td>
                                <td class="px-6 py-4 text-right">
                                    @if($assemblyWorkOrder->status === 'completed')
                                        <span class="font-semibold text-gray-900 dark:text-white">
                                            {{ number_format($item->actual_quantity ?? $item->planned_quantity, 4) }} {{ $item->unit }}
                                        </span>
                                    @else
                                        <span class="text-gray-400 italic text-xs">Awaiting processing</span>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Returns Section -->
            @if($assemblyWorkOrder->returns->isNotEmpty())
            <div class="rounded-2xl border border-gray-200 bg-white shadow-sm dark:border-gray-800 dark:bg-gray-900 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-800">
                    <h2 class="text-base font-bold text-gray-900 dark:text-white">Daftar Material Return</h2>
                    <p class="text-xs text-gray-500 mt-0.5">Material sisa yang dikembalikan dari lapangan ke gudang.</p>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm text-gray-500 dark:text-gray-400">
                        <thead class="bg-gray-50 text-xs font-semibold uppercase text-gray-700 dark:bg-gray-800 dark:text-gray-300">
                            <tr>
                                <th class="px-6 py-3">No. Return</th>
                                <th class="px-6 py-3">Tanggal</th>
                                <th class="px-6 py-3">Alasan</th>
                                <th class="px-6 py-3 text-right">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
                            @foreach($assemblyWorkOrder->returns as $ret)
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/40">
                                <td class="px-6 py-4 font-mono text-xs font-bold text-gray-950 dark:text-white">
                                    {{ $ret->document_number }}
                                </td>
                                <td class="px-6 py-4 text-xs">
                                    {{ $ret->return_date->format('d/m/Y') }}
                                </td>
                                <td class="px-6 py-4 text-sm max-w-xs truncate">
                                    {{ $ret->reason }}
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <span class="inline-flex rounded-full px-2 py-0.5 text-[10px] font-semibold border {{ $ret->status === 'approved' ? 'bg-emerald-50 text-emerald-700 border-emerald-200 dark:bg-emerald-950/40' : ($ret->status === 'rejected' ? 'bg-red-50 text-red-700 border-red-200 dark:bg-red-950/40' : 'bg-amber-50 text-amber-700 border-amber-200 dark:bg-amber-950/40') }}">
                                        {{ ucfirst($ret->status) }}
                                    </span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            @endif
        </div>

        <!-- Sidebar information -->
        <div class="space-y-6">
            <!-- QR Code & Status Tracker -->
            <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-800 dark:bg-gray-900 flex flex-col items-center text-center">
                <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ 
                    $assemblyWorkOrder->status === 'completed' ? 'bg-emerald-50 text-emerald-700 border-emerald-200 dark:bg-emerald-950/40 dark:text-emerald-400' : (
                    $assemblyWorkOrder->status === 'in_progress' ? 'bg-blue-50 text-blue-700 border-blue-200 dark:bg-blue-950/40 dark:text-blue-400' : (
                    $assemblyWorkOrder->status === 'approved' ? 'bg-indigo-50 text-indigo-700 border-indigo-200 dark:bg-indigo-950/40 dark:text-indigo-400' : (
                    $assemblyWorkOrder->status === 'rejected' ? 'bg-red-50 text-red-700 border-red-200 dark:bg-red-950/40 dark:text-red-400' : 'bg-gray-50 text-gray-600 border-gray-250 dark:bg-gray-800 dark:text-gray-300'
                ))) }} border mb-4">
                    {{ strtoupper($assemblyWorkOrder->status) }}
                </span>

                <!-- Mock Tracking QR Code Card -->
                <div class="w-full max-w-[200px] border border-gray-100 bg-gray-50 p-4 rounded-2xl dark:border-gray-800 dark:bg-gray-950 flex flex-col items-center">
                    <div class="bg-white p-3 rounded-xl shadow-inner mb-2 dark:bg-slate-900 border dark:border-gray-850">
                        <svg class="h-32 w-32 text-gray-900 dark:text-white" fill="currentColor" viewBox="0 0 24 24">
                            <!-- Premium stylized vector representation of a QR code -->
                            <path d="M2 2h8v8H2V2zm2 2v4h4V4H4zm14-2h4v8h-8V2zm6 2h-4v4h4V4zM2 14h8v8H2v-8zm2 2v4h4v-4H4zm16 2h2v4h-4v-2h2v-2zm-6-4h4v2h-4v-2zm4 2h2v2h-2v-2zm-4 4h2v2h-2v-2zm4 0h2v2h-2v-2zm-4-4h2v2h-2v-2zM4 6h2v2H4V6zm14 0h2v2h-2V6zM4 18h2v2H4v-2z"/>
                        </svg>
                    </div>
                    <span class="text-[10px] font-mono text-gray-400 break-all select-all font-semibold">
                        {{ $assemblyWorkOrder->qr_code }}
                    </span>
                    <span class="text-[9px] font-semibold text-gray-500 uppercase tracking-wider mt-1">QR CODE TRACKING</span>
                </div>
            </div>

            <!-- Man Power Info -->
            <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-800 dark:bg-gray-900">
                <h3 class="text-sm font-bold text-gray-900 dark:text-white mb-4">Tim Pelaksana & Otorisasi</h3>
                <div class="space-y-4">
                    <div class="flex items-center gap-3">
                        <div class="h-8 w-8 rounded-full bg-indigo-50 flex items-center justify-center text-indigo-600 dark:bg-indigo-950/40 dark:text-indigo-400 flex-shrink-0 text-xs font-semibold">SA</div>
                        <div>
                            <p class="text-xs text-gray-400 font-medium">Estimator (Pembuat)</p>
                            <p class="text-sm font-semibold text-gray-900 dark:text-white">{{ $assemblyWorkOrder->creator->name ?? 'System' }}</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="h-8 w-8 rounded-full bg-purple-50 flex items-center justify-center text-purple-600 dark:bg-purple-950/40 dark:text-purple-400 flex-shrink-0 text-xs font-semibold">QC</div>
                        <div>
                            <p class="text-xs text-gray-400 font-medium">Quality Control</p>
                            <p class="text-sm font-semibold text-gray-900 dark:text-white">{{ $assemblyWorkOrder->approver->name ?? '-' }}</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="h-8 w-8 rounded-full bg-amber-50 flex items-center justify-center text-amber-600 dark:bg-amber-950/40 dark:text-amber-400 flex-shrink-0 text-xs font-semibold">OP</div>
                        <div>
                            <p class="text-xs text-gray-400 font-medium">Operator Perakitan</p>
                            <p class="text-sm font-semibold text-gray-900 dark:text-white">{{ $assemblyWorkOrder->operator->name ?? '-' }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
