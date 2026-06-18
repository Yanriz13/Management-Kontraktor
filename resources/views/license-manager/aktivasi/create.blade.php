@extends('layouts.app')

@section('title', 'Aktivasi Perangkat')

@section('breadcrumb')
<li class="inline-flex items-center">
    <svg class="h-6 w-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/></svg>
    <a href="{{ route('license-manager.aktivasi.index') }}" class="ml-1 text-sm font-medium text-gray-700 hover:text-indigo-600 dark:text-gray-400 dark:hover:text-white md:ml-2">Aktivasi</a>
</li>
<li class="inline-flex items-center">
    <svg class="h-6 w-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/></svg>
    <span class="ml-1 text-sm font-medium text-gray-500 dark:text-gray-400 md:ml-2">Baru</span>
</li>
@endsection

@section('content')
<div class="space-y-6 max-w-2xl">
    <div>
        <h1 class="text-2xl font-bold tracking-tight text-gray-900 dark:text-white">Aktivasi Perangkat Baru</h1>
        <p class="text-sm text-gray-500 dark:text-gray-400">Otorisasikan perangkat komputer/tablet baru untuk menggunakan aplikasi Probis di bawah lisensi perusahaan yang valid.</p>
    </div>

    <form action="{{ route('license-manager.aktivasi.store') }}" method="POST" class="space-y-6">
        @csrf

        <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-800 dark:bg-gray-900 space-y-4">
            <div>
                <label for="license_id" class="block text-sm font-semibold text-gray-700 dark:text-gray-300">Pilih Lisensi Perusahaan</label>
                <select name="license_id" id="license_id" required
                    class="mt-1.5 block w-full rounded-xl border-gray-300 bg-gray-50 dark:bg-gray-850 dark:border-gray-700 text-gray-900 dark:text-white px-4 py-2.5 text-sm focus:border-indigo-500 focus:ring-indigo-500 @error('license_id') border-red-500 @enderror">
                    <option value="">-- Pilih Kunci Lisensi --</option>
                    @foreach($licenses as $lic)
                        <option value="{{ $lic->id }}" {{ old('license_id') == $lic->id ? 'selected' : '' }}>
                            {{ $lic->company_name }} — {{ $lic->license_key }} (Kapasitas: {{ $lic->max_users }} User)
                        </option>
                    @endforeach
                </select>
                @error('license_id')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="device_name" class="block text-sm font-semibold text-gray-700 dark:text-gray-300">Nama Perangkat</label>
                <input type="text" name="device_name" id="device_name" value="{{ old('device_name') }}" required placeholder="Contoh: Tablet Operator Line A, Laptop Admin Gudang"
                    class="mt-1.5 block w-full rounded-xl border-gray-300 bg-gray-50 dark:bg-gray-850 dark:border-gray-700 text-gray-900 dark:text-white px-4 py-2.5 text-sm focus:border-indigo-500 focus:ring-indigo-500 @error('device_name') border-red-500 @enderror">
                @error('device_name')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="device_id" class="block text-sm font-semibold text-gray-700 dark:text-gray-300">Hardware ID / MAC Address (Opsional)</label>
                <input type="text" name="device_id" id="device_id" value="{{ old('device_id') }}" placeholder="Contoh: AA:BB:CC:DD:EE:FF atau UUID Hardware"
                    class="mt-1.5 block w-full rounded-xl border-gray-300 bg-gray-50 dark:bg-gray-850 dark:border-gray-700 text-gray-900 dark:text-white px-4 py-2.5 text-sm focus:border-indigo-500 focus:ring-indigo-500 @error('device_id') border-red-500 @enderror">
                @error('device_id')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="flex justify-end gap-3">
            <a href="{{ route('license-manager.aktivasi.index') }}" class="rounded-xl border border-gray-300 bg-white px-5 py-2.5 text-sm font-semibold text-gray-700 hover:bg-gray-50 transition dark:bg-gray-800 dark:text-gray-300 dark:border-gray-700 dark:hover:bg-gray-700">
                Batal
            </a>
            <button type="submit" class="rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white shadow hover:bg-indigo-500 transition">
                Aktivasi Sekarang
            </button>
        </div>
    </form>
</div>
@endsection
