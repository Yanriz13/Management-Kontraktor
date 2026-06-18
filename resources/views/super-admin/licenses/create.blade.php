@extends('layouts.app')

@section('title', 'Buat Lisensi')

@section('breadcrumb')
<li class="inline-flex items-center">
    <svg class="h-6 w-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/></svg>
    <a href="{{ route('super-admin.licenses.index') }}" class="ml-1 text-sm font-medium text-gray-700 hover:text-indigo-600 dark:text-gray-400 dark:hover:text-white md:ml-2">Lisensi</a>
</li>
<li class="inline-flex items-center">
    <svg class="h-6 w-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/></svg>
    <span class="ml-1 text-sm font-medium text-gray-500 dark:text-gray-400 md:ml-2">Tambah</span>
</li>
@endsection

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
    <div>
        <h1 class="text-2xl font-bold tracking-tight text-gray-900 dark:text-white">Buat Lisensi Baru</h1>
        <p class="text-sm text-gray-500 dark:text-gray-400">Terbitkan license key baru untuk perusahaan kontraktor mitra.</p>
    </div>

    <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-800 dark:bg-gray-900">
        <form action="{{ route('super-admin.licenses.store') }}" method="POST" class="space-y-6">
            @csrf

            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                <!-- Company Name -->
                <div>
                    <label for="company_name" class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Nama Perusahaan Pelanggan</label>
                    <input type="text" name="company_name" id="company_name" required placeholder="PT Konstruksi Jaya" value="{{ old('company_name') }}"
                        class="mt-1 block w-full rounded-xl border-gray-300 dark:bg-gray-800 dark:border-gray-700 text-gray-900 dark:text-white px-4 py-2.5 text-sm focus:border-indigo-500 focus:ring-indigo-500 @error('company_name') border-red-500 @enderror">
                    @error('company_name')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Contact Email -->
                <div>
                    <label for="contact_email" class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Email Kontraktor Utama</label>
                    <input type="email" name="contact_email" id="contact_email" required placeholder="admin@kontraktor.com" value="{{ old('contact_email') }}"
                        class="mt-1 block w-full rounded-xl border-gray-300 dark:bg-gray-800 dark:border-gray-700 text-gray-900 dark:text-white px-4 py-2.5 text-sm focus:border-indigo-500 focus:ring-indigo-500 @error('contact_email') border-red-500 @enderror">
                    @error('contact_email')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 gap-6 sm:grid-cols-3">
                <!-- Contact Phone -->
                <div>
                    <label for="contact_phone" class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Telepon Kontak</label>
                    <input type="text" name="contact_phone" id="contact_phone" placeholder="021-xxxx" value="{{ old('contact_phone') }}"
                        class="mt-1 block w-full rounded-xl border-gray-300 dark:bg-gray-800 dark:border-gray-700 text-gray-900 dark:text-white px-4 py-2.5 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <!-- Max Users -->
                <div>
                    <label for="max_users" class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Batas Maksimal User</label>
                    <input type="number" name="max_users" id="max_users" required placeholder="10" value="{{ old('max_users', 5) }}"
                        class="mt-1 block w-full rounded-xl border-gray-300 dark:bg-gray-800 dark:border-gray-700 text-gray-900 dark:text-white px-4 py-2.5 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <!-- Issued At -->
                <div>
                    <label for="issued_at" class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Tanggal Rilis</label>
                    <input type="date" name="issued_at" id="issued_at" required value="{{ old('issued_at', date('Y-m-d')) }}"
                        class="mt-1 block w-full rounded-xl border-gray-300 dark:bg-gray-800 dark:border-gray-700 text-gray-900 dark:text-white px-4 py-2.5 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                </div>
            </div>

            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                <!-- Expired At -->
                <div>
                    <label for="expired_at" class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Tanggal Kedaluwarsa</label>
                    <input type="date" name="expired_at" id="expired_at" required value="{{ old('expired_at', date('Y-m-d', strtotime('+1 year'))) }}"
                        class="mt-1 block w-full rounded-xl border-gray-300 dark:bg-gray-800 dark:border-gray-700 text-gray-900 dark:text-white px-4 py-2.5 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <!-- Features Array checkboxes -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-200 mb-2">Modul / Fitur yang Aktif</label>
                    <div class="grid grid-cols-2 gap-2 text-sm">
                        <label class="flex items-center gap-2 cursor-pointer"><input type="checkbox" name="features[]" value="materials" checked class="rounded"> Materials</label>
                        <label class="flex items-center gap-2 cursor-pointer"><input type="checkbox" name="features[]" value="warehouse" checked class="rounded"> Warehouse</label>
                        <label class="flex items-center gap-2 cursor-pointer"><input type="checkbox" name="features[]" value="bom" checked class="rounded"> BOM & Formulas</label>
                        <label class="flex items-center gap-2 cursor-pointer"><input type="checkbox" name="features[]" value="assembly" checked class="rounded"> Work Order</label>
                    </div>
                </div>
            </div>

            <!-- Submit -->
            <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-100 dark:border-gray-800">
                <a href="{{ route('super-admin.licenses.index') }}" class="rounded-xl border border-gray-300 px-5 py-2.5 text-sm font-semibold text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-800 transition">
                    Batal
                </a>
                <button type="submit" class="rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white shadow hover:bg-indigo-500 transition">
                    Terbitkan Lisensi
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
