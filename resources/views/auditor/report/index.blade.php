@extends('layouts.app')

@section('title', 'Laporan Auditor')

@section('breadcrumb')
<li class="inline-flex items-center">
    <svg class="h-6 w-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/></svg>
    <a href="{{ route('auditor.report.index') }}" class="ml-1 text-sm font-medium text-gray-700 hover:text-indigo-600 dark:text-gray-400 dark:hover:text-white md:ml-2">Laporan</a>
</li>
@endsection

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-bold tracking-tight text-gray-900 dark:text-white">Pusat Laporan Audit</h1>
        <p class="text-sm text-gray-500 dark:text-gray-400">Pilih jenis laporan transaksional yang ingin diperiksa atau diekspor untuk kebutuhan audit kepatuhan lapangan.</p>
    </div>

    <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
        <!-- Activity Log Report -->
        <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-800 dark:bg-gray-900 flex flex-col justify-between space-y-4">
            <div class="space-y-2">
                <div class="h-10 w-10 rounded-xl bg-indigo-50 flex items-center justify-center text-indigo-600 dark:bg-indigo-950/30 dark:text-indigo-400">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
                    </svg>
                </div>
                <h3 class="text-base font-bold text-gray-900 dark:text-white">Laporan Aktivitas Log Sistem</h3>
                <p class="text-xs text-gray-500">Merekam kronologi lengkap log aktivitas seluruh operator, QC, gudang, dan admin dalam rentang waktu tertentu.</p>
            </div>

            <form action="{{ route('auditor.report.activity') }}" method="GET" class="space-y-3 pt-4 border-t border-gray-50 dark:border-gray-800/80">
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label for="act_date_from" class="block text-[10px] font-semibold text-gray-400 uppercase">Dari Tanggal</label>
                        <input type="date" name="date_from" id="act_date_from" required value="{{ date('Y-m-d') }}"
                            class="mt-1 block w-full rounded-xl border-gray-300 bg-gray-50 dark:bg-gray-850 dark:border-gray-700 text-gray-900 dark:text-white px-3 py-2 text-xs focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label for="act_date_to" class="block text-[10px] font-semibold text-gray-400 uppercase">Hingga Tanggal</label>
                        <input type="date" name="date_to" id="act_date_to" required value="{{ date('Y-m-d') }}"
                            class="mt-1 block w-full rounded-xl border-gray-300 bg-gray-50 dark:bg-gray-850 dark:border-gray-700 text-gray-900 dark:text-white px-3 py-2 text-xs focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                </div>
                <button type="submit" class="w-full rounded-xl bg-indigo-600 px-4 py-2.5 text-xs font-semibold text-white shadow hover:bg-indigo-500 transition">
                    Buka Laporan Aktivitas
                </button>
            </form>
        </div>

        <!-- Material Flow Report -->
        <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-800 dark:bg-gray-900 flex flex-col justify-between space-y-4">
            <div class="space-y-2">
                <div class="h-10 w-10 rounded-xl bg-amber-50 flex items-center justify-center text-amber-600 dark:bg-amber-950/30 dark:text-amber-400">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                    </svg>
                </div>
                <h3 class="text-base font-bold text-gray-900 dark:text-white">Laporan Rekapitulasi Aliran Material</h3>
                <p class="text-xs text-gray-500">Menyajikan rekap barang masuk (Material Receipt) dan barang keluar (Material Issue) yang terkonfirmasi dalam rentang tanggal.</p>
            </div>

            <form action="{{ route('auditor.report.material') }}" method="GET" class="space-y-3 pt-4 border-t border-gray-50 dark:border-gray-800/80">
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label for="mat_date_from" class="block text-[10px] font-semibold text-gray-400 uppercase">Dari Tanggal</label>
                        <input type="date" name="date_from" id="mat_date_from" required value="{{ date('Y-m-d') }}"
                            class="mt-1 block w-full rounded-xl border-gray-300 bg-gray-50 dark:bg-gray-850 dark:border-gray-700 text-gray-900 dark:text-white px-3 py-2 text-xs focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label for="mat_date_to" class="block text-[10px] font-semibold text-gray-400 uppercase">Hingga Tanggal</label>
                        <input type="date" name="date_to" id="mat_date_to" required value="{{ date('Y-m-d') }}"
                            class="mt-1 block w-full rounded-xl border-gray-300 bg-gray-50 dark:bg-gray-850 dark:border-gray-700 text-gray-900 dark:text-white px-3 py-2 text-xs focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                </div>
                <button type="submit" class="w-full rounded-xl bg-amber-600 px-4 py-2.5 text-xs font-semibold text-white shadow hover:bg-amber-500 transition">
                    Buka Laporan Material
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
