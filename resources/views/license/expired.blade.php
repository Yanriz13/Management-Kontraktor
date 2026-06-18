@extends('layouts.auth')

@section('title', 'Lisensi Kedaluwarsa')

@section('content')
<div class="flex min-h-full flex-col justify-center py-12 sm:px-6 lg:px-8">
    <div class="sm:mx-auto sm:w-full sm:max-w-md">
        <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-amber-500/10 text-amber-500 shadow-inner">
            <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
        </div>
        <h2 class="mt-6 text-center text-3xl font-extrabold tracking-tight text-white">Lisensi Kedaluwarsa</h2>
        <p class="mt-2 text-center text-sm text-slate-300">
            Sistem Manajemen Kontraktor Modular & Lisensi
        </p>
    </div>

    <div class="mt-8 sm:mx-auto sm:w-full sm:max-w-md">
        <div class="bg-white/10 backdrop-blur-xl border border-white/10 py-8 px-4 shadow-2xl rounded-2xl sm:px-10 text-center text-slate-200">
            <p class="mb-4">
                Masa berlaku lisensi untuk aplikasi ini telah habis.
            </p>
            <div class="rounded-xl bg-amber-950/40 border border-amber-800/40 p-4 text-sm text-amber-300 mb-6">
                {{ session('error') ?? 'Lisensi Anda telah kedaluwarsa. Silakan lakukan pembaruan lisensi.' }}
            </div>
            
            <p class="text-xs text-slate-400 mb-6">
                Silakan hubungi tim IT Support atau License Manager perusahaan Anda untuk memperpanjang lisensi ini.
            </p>
            
            @auth
                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="inline-flex w-full justify-center rounded-xl bg-slate-800 hover:bg-slate-700 text-white font-semibold py-3 px-4 shadow transition">
                        Keluar Akun
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}" class="inline-flex w-full justify-center rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white font-semibold py-3 px-4 shadow transition">
                    Kembali ke Login
                </a>
            @endauth
        </div>
    </div>
</div>
@endsection
