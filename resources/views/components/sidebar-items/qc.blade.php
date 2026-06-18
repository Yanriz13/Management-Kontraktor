{{-- QC Sidebar --}}
<p class="px-3 py-1 text-[10px] font-semibold uppercase tracking-widest text-gray-400">Quality Control</p>
<a href="{{ route('qc.dashboard') }}" class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm transition-colors duration-150 {{ request()->routeIs('qc.dashboard') ? 'bg-indigo-50 text-indigo-700 font-semibold' : 'text-gray-600 hover:bg-gray-100' }}">
    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
    Dashboard
</a>
<a href="{{ route('qc.approval-assembly.index') }}" class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm transition-colors duration-150 {{ request()->routeIs('qc.approval-assembly*') ? 'bg-indigo-50 text-indigo-700 font-semibold' : 'text-gray-600 hover:bg-gray-100' }}">
    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
    Approval Assembly
</a>
<a href="{{ route('qc.approval-formula.index') }}" class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm transition-colors duration-150 {{ request()->routeIs('qc.approval-formula*') ? 'bg-indigo-50 text-indigo-700 font-semibold' : 'text-gray-600 hover:bg-gray-100' }}">
    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/></svg>
    Approval Formula
</a>
<a href="{{ route('qc.return-material.index') }}" class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm transition-colors duration-150 {{ request()->routeIs('qc.return-material*') ? 'bg-indigo-50 text-indigo-700 font-semibold' : 'text-gray-600 hover:bg-gray-100' }}">
    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"/></svg>
    Return Material
</a>
