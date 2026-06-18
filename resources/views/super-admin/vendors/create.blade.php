@extends('layouts.app')

@section('title', 'Tambah Vendor')

@section('breadcrumb')
<li class="inline-flex items-center">
    <svg class="h-6 w-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/></svg>
    <a href="{{ route('super-admin.vendors.index') }}" class="ml-1 text-sm font-medium text-gray-700 hover:text-indigo-600 dark:text-gray-400 dark:hover:text-white md:ml-2">Vendor</a>
</li>
<li class="inline-flex items-center">
    <svg class="h-6 w-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/></svg>
    <span class="ml-1 text-sm font-medium text-gray-500 dark:text-gray-400 md:ml-2">Tambah</span>
</li>
@endsection

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
    <div>
        <h1 class="text-2xl font-bold tracking-tight text-gray-900 dark:text-white">Tambah Vendor Baru</h1>
        <p class="text-sm text-gray-500 dark:text-gray-400">Daftarkan mitra supplier baru ke sistem.</p>
    </div>

    <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-800 dark:bg-gray-900">
        <form action="{{ route('super-admin.vendors.store') }}" method="POST" class="space-y-6">
            @csrf

            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                <!-- Code -->
                <div>
                    <label for="code" class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Kode Vendor</label>
                    <input type="text" name="code" id="code" required placeholder="VND-00X" value="{{ old('code') }}"
                        class="mt-1 block w-full rounded-xl border-gray-300 dark:bg-gray-800 dark:border-gray-700 text-gray-900 dark:text-white px-4 py-2.5 text-sm focus:border-indigo-500 focus:ring-indigo-500 @error('code') border-red-500 @enderror">
                    @error('code')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Name -->
                <div>
                    <label for="name" class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Nama Perusahaan Vendor</label>
                    <input type="text" name="name" id="name" required placeholder="PT Jaya Abadi" value="{{ old('name') }}"
                        class="mt-1 block w-full rounded-xl border-gray-300 dark:bg-gray-800 dark:border-gray-700 text-gray-900 dark:text-white px-4 py-2.5 text-sm focus:border-indigo-500 focus:ring-indigo-500 @error('name') border-red-500 @enderror">
                    @error('name')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 gap-6 sm:grid-cols-3">
                <!-- Contact Person -->
                <div>
                    <label for="contact_person" class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Contact Person</label>
                    <input type="text" name="contact_person" id="contact_person" value="{{ old('contact_person') }}"
                        class="mt-1 block w-full rounded-xl border-gray-300 dark:bg-gray-800 dark:border-gray-700 text-gray-900 dark:text-white px-4 py-2.5 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <!-- Phone -->
                <div>
                    <label for="phone" class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Nomor Telepon</label>
                    <input type="text" name="phone" id="phone" placeholder="081xxx" value="{{ old('phone') }}"
                        class="mt-1 block w-full rounded-xl border-gray-300 dark:bg-gray-800 dark:border-gray-700 text-gray-900 dark:text-white px-4 py-2.5 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <!-- Email -->
                <div>
                    <label for="email" class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Email</label>
                    <input type="email" name="email" id="email" placeholder="vendor@domain.com" value="{{ old('email') }}"
                        class="mt-1 block w-full rounded-xl border-gray-300 dark:bg-gray-800 dark:border-gray-700 text-gray-900 dark:text-white px-4 py-2.5 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                </div>
            </div>

            <!-- Address -->
            <div>
                <label for="address" class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Alamat Perusahaan</label>
                <textarea name="address" id="address" rows="3"
                    class="mt-1 block w-full rounded-xl border-gray-300 dark:bg-gray-800 dark:border-gray-700 text-gray-900 dark:text-white px-4 py-2.5 text-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('address') }}</textarea>
            </div>

            <!-- Status -->
            <div>
                <label for="status" class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Status Vendor</label>
                <select name="status" id="status" required
                    class="mt-1 block w-full rounded-xl border-gray-300 dark:bg-gray-800 dark:border-gray-700 text-gray-900 dark:text-white px-4 py-2.5 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                    <option value="active" {{ old('status') === 'active' ? 'selected' : '' }}>Aktif</option>
                    <option value="inactive" {{ old('status') === 'inactive' ? 'selected' : '' }}>Nonaktif</option>
                </select>
            </div>

            <!-- Submit -->
            <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-100 dark:border-gray-800">
                <a href="{{ route('super-admin.vendors.index') }}" class="rounded-xl border border-gray-300 px-5 py-2.5 text-sm font-semibold text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-800 transition">
                    Batal
                </a>
                <button type="submit" class="rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white shadow hover:bg-indigo-500 transition">
                    Simpan Vendor
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
