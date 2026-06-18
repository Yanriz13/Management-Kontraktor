@php
function sidebarLink($label, $route, $icon, $active = null) {
    $isActive = $active ? request()->routeIs($active) : request()->routeIs($route . '*');
    $activeClass = $isActive
        ? 'bg-indigo-50 dark:bg-indigo-900/30 text-indigo-700 dark:text-indigo-300 font-semibold'
        : 'text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800 hover:text-gray-900 dark:hover:text-gray-100';
    return $activeClass;
}
@endphp

{{-- Super Admin Sidebar --}}
<p class="px-3 py-1 text-[10px] font-semibold uppercase tracking-widest text-gray-400 dark:text-gray-600">Master Data</p>

<a href="{{ route('super-admin.dashboard') }}"
   class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm transition-colors duration-150 {{ sidebarLink('Dashboard', 'super-admin.dashboard', '') }}">
    <svg class="h-4 w-4 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
    Dashboard
</a>

<a href="{{ route('super-admin.users.index') }}"
   class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm transition-colors duration-150 {{ sidebarLink('Users', 'super-admin.users', '') }}">
    <svg class="h-4 w-4 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
    Master User
</a>

<a href="{{ route('super-admin.roles.index') }}"
   class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm transition-colors duration-150 {{ sidebarLink('Roles', 'super-admin.roles', '') }}">
    <svg class="h-4 w-4 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
    Master Role
</a>

<a href="{{ route('super-admin.vendors.index') }}"
   class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm transition-colors duration-150 {{ sidebarLink('Vendors', 'super-admin.vendors', '') }}">
    <svg class="h-4 w-4 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
    Master Vendor
</a>

<a href="{{ route('super-admin.materials.index') }}"
   class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm transition-colors duration-150 {{ sidebarLink('Materials', 'super-admin.materials', '') }}">
    <svg class="h-4 w-4 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
    Master Material
</a>

<a href="{{ route('super-admin.locations.index') }}"
   class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm transition-colors duration-150 {{ sidebarLink('Locations', 'super-admin.locations', '') }}">
    <svg class="h-4 w-4 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
    Master Lokasi
</a>

<a href="{{ route('super-admin.formulas.index') }}"
   class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm transition-colors duration-150 {{ sidebarLink('Formulas', 'super-admin.formulas', '') }}">
    <svg class="h-4 w-4 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
    Master Formula
</a>

<div class="my-2 border-t border-gray-100 dark:border-gray-800"></div>
<p class="px-3 py-1 text-[10px] font-semibold uppercase tracking-widest text-gray-400 dark:text-gray-600">Lisensi & Monitoring</p>

<a href="{{ route('super-admin.licenses.index') }}"
   class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm transition-colors duration-150 {{ sidebarLink('Licenses', 'super-admin.licenses', '') }}">
    <svg class="h-4 w-4 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/></svg>
    Master License
</a>
