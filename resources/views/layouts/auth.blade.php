<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Login') — Probis</title>
    <meta name="description" content="Sistem Manajemen Kontraktor Modular & Lisensi">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full bg-gradient-to-br from-slate-900 via-indigo-950 to-slate-900 font-inter antialiased">
    @yield('content')

    <!-- Global Full-Screen Loader Overlay -->
    <div id="global-loader" class="fixed inset-0 bg-slate-950/80 backdrop-blur-sm flex flex-col items-center justify-center z-[9999] transition-opacity duration-300 hidden">
        <div class="rounded-2xl bg-slate-900 border border-slate-800 p-6 shadow-2xl flex flex-col items-center gap-4 max-w-xs text-center">
            <div class="relative flex h-16 w-16 items-center justify-center">
                <div class="animate-spin absolute h-full w-full rounded-full border-4 border-slate-800 border-t-indigo-500"></div>
                <svg class="h-6 w-6 text-indigo-400 animate-pulse" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                </svg>
            </div>
            <div>
                <h3 class="text-sm font-bold text-white">Memproses Masuk</h3>
                <p class="text-[11px] text-slate-400 mt-1">Menghubungkan ke sistem. Mohon tunggu sebentar...</p>
            </div>
        </div>
    </div>

    <script>
    document.addEventListener('submit', function(e) {
        const form = e.target;
        if (form.checkValidity && !form.checkValidity()) {
            return;
        }
        const loader = document.getElementById('global-loader');
        if (loader) {
            loader.classList.remove('hidden');
        }
    });
    </script>
</body>
</html>
