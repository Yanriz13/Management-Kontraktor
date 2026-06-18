@extends('layouts.app')

@section('title', 'System Monitoring')

@section('breadcrumb')
<li class="inline-flex items-center">
    <svg class="h-6 w-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/></svg>
    <a href="{{ route('super-admin.monitoring') }}" class="ml-1 text-sm font-medium text-gray-700 hover:text-indigo-600 dark:text-gray-400 dark:hover:text-white md:ml-2">Monitoring</a>
</li>
@endsection

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-bold tracking-tight text-gray-900 dark:text-white">Audit Trail - Log Aktivitas Sistem</h1>
        <p class="text-sm text-gray-500 dark:text-gray-400">Rekam jejak seluruh operasi tulis dan perubahan data di dalam sistem.</p>
    </div>

    <!-- Table -->
    <div class="rounded-2xl border border-gray-200 bg-white shadow-sm dark:border-gray-800 dark:bg-gray-900 overflow-hidden">
        <div class="px-6 py-4 bg-gray-50 dark:bg-gray-800 border-b border-gray-200/50">
            <h3 class="text-sm font-bold text-gray-900 dark:text-white uppercase tracking-wider">Log Aktivitas Terbaru</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-gray-500 dark:text-gray-400">
                <thead class="bg-gray-50 text-xs font-semibold uppercase text-gray-700 dark:bg-gray-800 dark:text-gray-300">
                    <tr>
                        <th class="px-6 py-4">Deskripsi</th>
                        <th class="px-6 py-4">User</th>
                        <th class="px-6 py-4">Event</th>
                        <th class="px-6 py-4">Tipe Subjek</th>
                        <th class="px-6 py-4">Waktu</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
                    @forelse($activities as $activity)
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/40">
                        <td class="px-6 py-4 font-semibold text-gray-900 dark:text-white">
                            {{ $activity->description }}
                        </td>
                        <td class="px-6 py-4 text-xs font-medium text-gray-700 dark:text-gray-300">
                            {{ $activity->causer->name ?? 'System' }}
                        </td>
                        <td class="px-6 py-4 text-xs">
                            <span class="inline-flex rounded-full px-2 py-0.5 font-semibold {{ $activity->event === 'created' ? 'bg-emerald-100 text-emerald-800' : ($activity->event === 'deleted' ? 'bg-red-100 text-red-800' : 'bg-blue-100 text-blue-800') }}">
                                {{ ucfirst($activity->event ?? 'Log') }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-xs font-mono text-gray-600 dark:text-gray-400">
                            {{ class_basename($activity->subject_type ?? 'N/A') }}
                        </td>
                        <td class="px-6 py-4 text-xs text-gray-650 dark:text-gray-400">
                            {{ $activity->created_at->format('d/m/Y H:i:s') }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center text-gray-400">Belum ada catatan log aktivitas.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($activities->hasPages())
        <div class="border-t border-gray-200 dark:border-gray-800 px-6 py-4">
            {{ $activities->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
