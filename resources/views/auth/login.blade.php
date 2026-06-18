@extends('layouts.auth')

@section('title', 'Login')

@section('content')
<div class="flex min-h-full flex-col justify-center py-12 sm:px-6 lg:px-8">
    <div class="sm:mx-auto sm:w-full sm:max-w-md">
        <!-- Logo / Icon -->
        <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-xl bg-indigo-600 text-white shadow-lg shadow-indigo-500/30">
            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
            </svg>
        </div>
        <h2 class="mt-6 text-center text-3xl font-extrabold tracking-tight text-white">PROBIS</h2>
        <p class="mt-2 text-center text-sm text-slate-300">
            Sistem Manajemen Kontraktor Modular & Lisensi
        </p>
    </div>

    <div class="mt-8 sm:mx-auto sm:w-full sm:max-w-md">
        <div class="bg-white/10 backdrop-blur-xl border border-white/10 py-8 px-4 shadow-2xl rounded-2xl sm:px-10">
            <form class="space-y-6" action="{{ route('login') }}" method="POST">
                @csrf

                <!-- Email Address -->
                <div>
                    <label for="email" class="block text-sm font-medium text-slate-200">Email Address</label>
                    <div class="mt-1">
                        <input id="email" name="email" type="email" autocomplete="email" required value="{{ old('email') }}"
                            class="block w-full rounded-xl border-slate-700 bg-slate-900/50 text-white placeholder-slate-400 focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm px-4 py-3 border @error('email') border-red-500 @enderror"
                            placeholder="nama@perusahaan.com">
                    </div>
                    @error('email')
                        <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Password -->
                <div>
                    <label for="password" class="block text-sm font-medium text-slate-200">Password</label>
                    <div class="mt-1">
                        <input id="password" name="password" type="password" autocomplete="current-password" required
                            class="block w-full rounded-xl border-slate-700 bg-slate-900/50 text-white placeholder-slate-400 focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm px-4 py-3 border @error('password') border-red-500 @enderror"
                            placeholder="••••••••">
                    </div>
                    @error('password')
                        <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Remember Me -->
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <input id="remember" name="remember" type="checkbox"
                            class="h-4 w-4 rounded border-slate-700 bg-slate-900 text-indigo-600 focus:ring-indigo-500">
                        <label for="remember" class="ml-2 block text-sm text-slate-300">Ingat Saya</label>
                    </div>
                </div>

                <!-- Submit Button -->
                <div>
                    <button type="submit"
                        class="flex w-full justify-center rounded-xl bg-indigo-600 px-4 py-3 text-sm font-semibold text-white shadow-lg hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600 transition duration-150">
                        Masuk Ke Aplikasi
                    </button>
                </div>
            </form>

            <!-- Quick Logins for Seeding/Testing -->
            <div class="mt-8 border-t border-slate-800 pt-6">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400 mb-3">Pintasan Akun Demo (Password: password)</p>
                <div class="grid grid-cols-2 gap-2 text-xs">
                    <button onclick="fillLogin('superadmin@probis.com')" class="rounded-lg bg-slate-800/80 px-2 py-1.5 text-left text-slate-300 hover:bg-indigo-950/40 hover:text-white transition">
                        🔑 Super Admin
                    </button>
                    <button onclick="fillLogin('gudang@probis.com')" class="rounded-lg bg-slate-800/80 px-2 py-1.5 text-left text-slate-300 hover:bg-indigo-950/40 hover:text-white transition">
                        📦 Admin Gudang
                    </button>
                    <button onclick="fillLogin('engineer@probis.com')" class="rounded-lg bg-slate-800/80 px-2 py-1.5 text-left text-slate-300 hover:bg-indigo-950/40 hover:text-white transition">
                        🛠️ Engineer
                    </button>
                    <button onclick="fillLogin('qc@probis.com')" class="rounded-lg bg-slate-800/80 px-2 py-1.5 text-left text-slate-300 hover:bg-indigo-950/40 hover:text-white transition">
                        🔍 QC
                    </button>
                    <button onclick="fillLogin('operator@probis.com')" class="rounded-lg bg-slate-800/80 px-2 py-1.5 text-left text-slate-300 hover:bg-indigo-950/40 hover:text-white transition">
                        ⚙️ Operator
                    </button>
                    <button onclick="fillLogin('license@probis.com')" class="rounded-lg bg-slate-800/80 px-2 py-1.5 text-left text-slate-300 hover:bg-indigo-950/40 hover:text-white transition">
                        🪪 License Manager
                    </button>
                    <button onclick="fillLogin('auditor@probis.com')" class="col-span-2 rounded-lg bg-slate-800/80 px-2 py-1.5 text-left text-slate-300 hover:bg-indigo-950/40 hover:text-white transition text-center">
                        📊 Auditor
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function fillLogin(email) {
    document.getElementById('email').value = email;
    document.getElementById('password').value = 'password';
    document.querySelector('form').submit();
}
</script>
@endsection
