<header id="app-header" class="sticky top-0 z-40 flex h-16 w-full items-center justify-between border-b border-gray-200 bg-white/80 dark:bg-gray-900/80 backdrop-blur-md px-6 shadow-sm dark:border-gray-800">
    <!-- Left: Mobile Toggle -->
    <div class="flex items-center">
        <button id="sidebar-toggle" onclick="document.getElementById('sidebar').classList.toggle('-translate-x-full')" class="mr-4 rounded-lg p-2 text-gray-500 hover:bg-gray-100 hover:text-gray-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 lg:hidden">
            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
        </button>
        <span class="hidden sm:inline-block text-sm font-semibold text-gray-700 dark:text-gray-200">
            Selamat Datang, {{ auth()->user()->name }}
        </span>
    </div>

    <!-- Right: License Status and User Profile -->
    <div class="flex items-center gap-4">
        @if(isset($currentLicense))
            <span class="inline-flex items-center gap-1.5 rounded-full bg-indigo-50 px-2 py-1 text-xs font-medium text-indigo-700 dark:bg-indigo-950/50 dark:text-indigo-400 border border-indigo-200 dark:border-indigo-800">
                <span class="h-1.5 w-1.5 rounded-full bg-indigo-500"></span>
                Lisensi Aktif
            </span>
        @endif

        <div class="flex items-center gap-3 border-l border-gray-200 dark:border-gray-800 pl-4">
            <div class="text-right hidden sm:block">
                <p class="text-sm font-semibold text-gray-800 dark:text-gray-200">{{ auth()->user()->name }}</p>
                <p class="text-[10px] font-bold uppercase tracking-wider text-indigo-600 dark:text-indigo-400">
                    {{ auth()->user()->roles->pluck('name')->first() ?? 'User' }}
                </p>
            </div>
            
            <form action="{{ route('logout') }}" method="POST" class="inline">
                @csrf
                <button type="submit" class="flex items-center justify-center rounded-lg p-2 text-gray-500 hover:bg-red-50 hover:text-red-600 transition-colors focus:outline-none dark:hover:bg-red-950/20" title="Keluar">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                    </svg>
                </button>
            </form>
        </div>
    </div>
</header>
