{{-- Dynamic Sidebar Component --}}
<aside id="sidebar" class="fixed inset-y-0 left-0 z-50 w-64 bg-white dark:bg-gray-900 border-r border-gray-200 dark:border-gray-800 shadow-xl transform -translate-x-full lg:translate-x-0 transition-transform duration-300 ease-in-out flex flex-col">

    <!-- Logo -->
    <div class="flex h-16 items-center gap-3 px-5 border-b border-gray-100 dark:border-gray-800 flex-shrink-0">
        <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-gradient-to-br from-indigo-500 to-purple-600 shadow-lg shadow-indigo-200">
            <svg class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
            </svg>
        </div>
        <div>
            <span class="text-base font-bold text-gray-900 dark:text-white">Probis</span>
            <p class="text-[10px] text-gray-400 dark:text-gray-500 leading-none">Contractor Management</p>
        </div>
    </div>

    <!-- User Info -->
    <div class="px-4 py-3 border-b border-gray-100 dark:border-gray-800">
        <div class="flex items-center gap-3">
            <div class="h-8 w-8 rounded-full bg-gradient-to-br from-indigo-400 to-purple-500 flex items-center justify-center text-white text-xs font-bold flex-shrink-0">
                {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
            </div>
            <div class="min-w-0">
                <p class="text-sm font-semibold text-gray-800 dark:text-gray-100 truncate">{{ auth()->user()->name }}</p>
                <p class="text-xs text-indigo-600 dark:text-indigo-400 truncate capitalize">
                    {{ auth()->user()->getRoleNames()->first() ?? 'User' }}
                </p>
            </div>
        </div>
    </div>

    <!-- Navigation -->
    <nav class="flex-1 overflow-y-auto px-3 py-3 space-y-0.5">

        @php
            $role = auth()->user()->getRoleNames()->first();
        @endphp

        {{-- SUPER ADMIN --}}
        @if($role === 'super-admin')
            @include('components.sidebar-items.super-admin')
        @endif

        {{-- ADMIN GUDANG --}}
        @if($role === 'admin-gudang')
            @include('components.sidebar-items.admin-gudang')
        @endif

        {{-- ENGINEER --}}
        @if($role === 'engineer')
            @include('components.sidebar-items.engineer')
        @endif

        {{-- QC --}}
        @if($role === 'qc')
            @include('components.sidebar-items.qc')
        @endif

        {{-- OPERATOR --}}
        @if($role === 'operator')
            @include('components.sidebar-items.operator')
        @endif

        {{-- LICENSE MANAGER --}}
        @if($role === 'license-manager')
            @include('components.sidebar-items.license-manager')
        @endif

        {{-- AUDITOR --}}
        @if($role === 'auditor')
            @include('components.sidebar-items.auditor')
        @endif
    </nav>

    <!-- Logout -->
    <div class="px-3 py-3 border-t border-gray-100 dark:border-gray-800">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="flex w-full items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-900/20 transition-colors duration-150">
                <svg class="h-4 w-4 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                </svg>
                Keluar
            </button>
        </form>
    </div>
</aside>

<!-- Overlay for mobile -->
<div id="sidebar-overlay" class="fixed inset-0 z-40 bg-black/50 lg:hidden hidden" onclick="toggleSidebar()"></div>

<script>
function toggleSidebar() {
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('sidebar-overlay');
    sidebar.classList.toggle('-translate-x-full');
    overlay.classList.toggle('hidden');
}
</script>
