<!DOCTYPE html>
<html lang="id" class="h-full">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — Probis</title>
    <meta name="description" content="Sistem Manajemen Kontraktor Modular & Lisensi Probis">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        @media print {
            /* Reset body, HTML and structural containers height and overflow to prevent scrollbars & clipping */
            html, body {
                height: auto !important;
                min-height: 0 !important;
                overflow: visible !important;
                background: white !important;
                color: black !important;
            }
            
            div, main, #main-content {
                height: auto !important;
                min-height: 0 !important;
                overflow: visible !important;
                position: static !important;
                width: 100% !important;
                max-width: 100% !important;
                padding: 0 !important;
                margin: 0 !important;
                box-shadow: none !important;
                border: none !important;
            }

            /* Hide elements not required on paper */
            aside, header, #sidebar, #app-header, nav, footer, .print\:hidden, [class*="print:hidden"] {
                display: none !important;
            }
            
            /* Remove offset margin for main content area */
            .lg\:ml-64, [class*="lg:ml-"] {
                margin-left: 0 !important;
            }
        }
    </style>
</head>

<body class="h-full bg-gray-50 dark:bg-gray-950 font-inter antialiased">

    <div class="flex h-full">
        <!-- Sidebar -->
        @include('components.sidebar')

        <!-- Main Content -->
        <div class="flex-1 flex flex-col min-h-screen overflow-hidden lg:ml-64">
            <!-- Top Header -->
            @include('components.header')

            <!-- Page Content -->
            <main id="main-content" class="flex-1 overflow-y-auto p-4 sm:p-6 lg:p-8">
                <!-- Breadcrumb -->
                @hasSection('breadcrumb')
                    @include('components.breadcrumb')
                @endif

                <!-- Flash Messages (SweetAlert2) -->
                @if(session('success'))
                    <div id="flash-data-success" class="hidden" data-message="{{ session('success') }}"></div>
                @endif

                @if(session('error'))
                    <div id="flash-data-error" class="hidden" data-message="{{ session('error') }}"></div>
                @endif

                @yield('content')
            </main>

            <!-- Footer -->
            <footer class="border-t border-gray-200 dark:border-gray-800 px-6 py-3">
                <p class="text-xs text-gray-500 dark:text-gray-500">© {{ date('Y') }} Kontraktor — Sistem Manajemen
                    Kontraktor Modular & Lisensi. All rights reserved.</p>
            </footer>
        </div>
    </div>

    <!-- Global AJAX SPA Router Loading Bar -->
    <div id="loading-bar"
        class="fixed top-0 left-0 right-0 h-1 bg-indigo-600 dark:bg-indigo-500 z-50 transform origin-left transition-all duration-300 scale-x-0">
    </div>

    <script>
        // Global SweetAlert2 trigger for flash messages
        function showSweetAlert() {
            const successEl = document.getElementById('flash-data-success');
            if (successEl) {
                const message = successEl.getAttribute('data-message');
                Swal.fire({
                    title: 'Berhasil!',
                    text: message,
                    icon: 'success',
                    confirmButtonColor: '#4f46e5',
                    background: document.documentElement.classList.contains('dark') ? '#111827' : '#ffffff',
                    color: document.documentElement.classList.contains('dark') ? '#ffffff' : '#111827',
                    customClass: {
                        popup: 'rounded-2xl border border-gray-100 dark:border-gray-800 shadow-2xl',
                        confirmButton: 'rounded-xl px-5 py-2.5 text-sm font-semibold'
                    }
                });
                successEl.remove();
            }

            const errorEl = document.getElementById('flash-data-error');
            if (errorEl) {
                const message = errorEl.getAttribute('data-message');
                Swal.fire({
                    title: 'Error!',
                    text: message,
                    icon: 'error',
                    confirmButtonColor: '#ef4444',
                    background: document.documentElement.classList.contains('dark') ? '#111827' : '#ffffff',
                    color: document.documentElement.classList.contains('dark') ? '#ffffff' : '#111827',
                    customClass: {
                        popup: 'rounded-2xl border border-gray-100 dark:border-gray-800 shadow-2xl',
                        confirmButton: 'rounded-xl px-5 py-2.5 text-sm font-semibold'
                    }
                });
                errorEl.remove();
            }
        }
        showSweetAlert();

        // Global AJAX PJAX-style Page Swapper
        (function () {
            let activeController = null;

            function showTableLoading() {
                const bar = document.getElementById('loading-bar');
                if (bar) {
                    bar.style.transition = 'transform 10s cubic-bezier(0.1, 0.8, 0.3, 1)';
                    bar.style.transform = 'scale-x(0.9)'; // slowly progress to 90%
                }

                // Find tables inside the main content and add specific loading spinner overlays
                const tables = document.querySelectorAll('#main-content table');
                tables.forEach(table => {
                    const wrapper = table.closest('.rounded-2xl') || table.closest('div');
                    if (wrapper) {
                        wrapper.classList.add('relative');
                        // Check if overlay already exists
                        if (!wrapper.querySelector('.table-loading-overlay')) {
                            const overlay = document.createElement('div');
                            overlay.className = 'table-loading-overlay absolute inset-0 bg-white/70 dark:bg-gray-950/70 backdrop-blur-[1px] flex items-center justify-center z-10 transition-opacity duration-200 opacity-0';
                            overlay.innerHTML = `
                        <div class="flex flex-col items-center gap-2">
                            <svg class="animate-spin h-8 w-8 text-indigo-600 dark:text-indigo-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            <span class="text-xs font-semibold text-gray-500 dark:text-gray-400">Memuat data...</span>
                        </div>
                    `;
                            wrapper.appendChild(overlay);
                            // Trigger reflow for opacity transition
                            setTimeout(() => overlay.classList.remove('opacity-0'), 10);
                        }
                    }
                });
            }

            function showSkeletonLoading() {
                const bar = document.getElementById('loading-bar');
                if (bar) {
                    bar.style.transition = 'transform 10s cubic-bezier(0.1, 0.8, 0.3, 1)';
                    bar.style.transform = 'scale-x(0.9)'; // slowly progress to 90%
                }

                const main = document.getElementById('main-content');
                if (main) {
                    // Render a beautiful skeleton loader instantly representing a page table container
                    main.innerHTML = `
                <div class="space-y-6 animate-pulse">
                    <!-- Header Skeleton -->
                    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                        <div class="space-y-2 w-1/3">
                            <div class="h-7 bg-gray-250 dark:bg-gray-800 rounded-lg w-3/4"></div>
                            <div class="h-4 bg-gray-200 dark:bg-gray-850 rounded-lg w-full"></div>
                        </div>
                        <div class="h-10 bg-gray-250 dark:bg-gray-850 rounded-xl w-32"></div>
                    </div>
                    
                    <!-- Search/Filter Skeleton -->
                    <div class="rounded-2xl border border-gray-200 dark:border-gray-800 bg-white dark:bg-gray-900 p-5 shadow-sm space-y-4">
                        <div class="h-10 bg-gray-200 dark:bg-gray-850 rounded-xl w-full"></div>
                    </div>

                    <!-- Table Card Skeleton -->
                    <div class="rounded-2xl border border-gray-200 dark:border-gray-800 bg-white dark:bg-gray-900 overflow-hidden shadow-sm h-72 relative flex flex-col justify-center items-center">
                        <div class="absolute inset-0 bg-white/40 dark:bg-gray-950/40 flex flex-col items-center justify-center gap-2">
                            <svg class="animate-spin h-8 w-8 text-indigo-600 dark:text-indigo-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            <span class="text-xs font-semibold text-gray-500 dark:text-gray-400">Memuat halaman...</span>
                        </div>
                    </div>
                </div>
            `;
                }
            }

            function hideLoading() {
                const bar = document.getElementById('loading-bar');
                if (bar) {
                    bar.style.transition = 'transform 0.2s ease-out';
                    bar.style.transform = 'scale-x(1)';
                    setTimeout(() => {
                        bar.style.transition = 'none';
                        bar.style.transform = 'scale-x(0)';
                    }, 200);
                }

                // Remove table loading overlays
                const overlays = document.querySelectorAll('.table-loading-overlay');
                overlays.forEach(overlay => {
                    overlay.classList.add('opacity-0');
                    setTimeout(() => overlay.remove(), 200);
                });
            }

            function executeScripts(container) {
                const scripts = container.querySelectorAll('script');
                scripts.forEach(oldScript => {
                    // Avoid re-running main app bundles
                    if (oldScript.src && (oldScript.src.includes('app.js') || oldScript.src.includes('vite') || oldScript.src.includes('hot'))) {
                        return;
                    }
                    const newScript = document.createElement('script');
                    Array.from(oldScript.attributes).forEach(attr => newScript.setAttribute(attr.name, attr.value));
                    newScript.textContent = oldScript.textContent;
                    document.body.appendChild(newScript);
                    newScript.remove(); // Cleanup DOM, script runs synchronously
                });
            }

            function loadPage(url, pushState = true) {
                if (activeController) {
                    activeController.abort();
                }
                activeController = new AbortController();

                const currentUrl = new URL(window.location.href);
                const targetUrl = new URL(url);
                const isSamePage = currentUrl.pathname === targetUrl.pathname;

                if (isSamePage) {
                    // Same page pagination/filtering: show overlay on current table
                    showTableLoading();
                } else {
                    // Different page menu change: show skeleton instantly and update URL
                    showSkeletonLoading();
                    if (pushState) {
                        window.history.pushState({ path: url }, '', url);
                    }
                }

                fetch(url, { signal: activeController.signal })
                    .then(res => {
                        if (!res.ok) throw new Error('Response error');
                        return res.text();
                    })
                    .then(html => {
                        const parser = new DOMParser();
                        const doc = parser.parseFromString(html, 'text/html');

                        // Swap main content
                        const currentMain = document.getElementById('main-content');
                        const newMain = doc.getElementById('main-content');
                        if (currentMain && newMain) {
                            currentMain.innerHTML = newMain.innerHTML;
                            currentMain.scrollTop = 0;
                        }

                        // Swap sidebar (active state updates)
                        const currentSidebar = document.getElementById('sidebar');
                        const newSidebar = doc.getElementById('sidebar');
                        if (currentSidebar && newSidebar) {
                            currentSidebar.innerHTML = newSidebar.innerHTML;
                        }

                        // Swap app header
                        const currentHeader = document.getElementById('app-header');
                        const newHeader = doc.getElementById('app-header');
                        if (currentHeader && newHeader) {
                            currentHeader.innerHTML = newHeader.innerHTML;
                        }

                        // Update Title
                        document.title = doc.title;

                        // Push state to browser history
                        if (pushState) {
                            window.history.pushState({ path: url }, '', url);
                        }

                        // Execute scripts in main content and newly parsed document body
                        if (newMain) executeScripts(newMain);
                        executeScripts(doc.body);

                        showSweetAlert();
                        hideLoading();
                        window.dispatchEvent(new Event('page-loaded'));
                    })
                    .catch(err => {
                        if (err.name === 'AbortError') return;
                        console.warn('AJAX load failed, falling back to full redirect:', err);
                        hideLoading();
                        window.location.href = url;
                    });
            }

            // Intercept clicks on links
            document.addEventListener('click', function (e) {
                const link = e.target.closest('a');
                if (!link) return;

                // Skip non-local or special actions
                try {
                    const url = new URL(link.href, window.location.href);
                    if (url.origin !== window.location.origin) return;
                } catch (e) {
                    return;
                }

                const href = link.getAttribute('href');
                if (!href || href.startsWith('#') || href.startsWith('javascript:')) return;
                if (link.hasAttribute('download') || link.getAttribute('target') === '_blank') return;
                if (link.closest('form') || link.classList.contains('no-ajax')) return;

                e.preventDefault();
                loadPage(link.href);
            });

            function showGlobalLoader() {
                const loader = document.getElementById('global-loader');
                if (loader) {
                    loader.classList.remove('hidden');
                    loader.style.opacity = '1';
                }
            }

            function hideGlobalLoader() {
                const loader = document.getElementById('global-loader');
                if (loader) {
                    loader.style.opacity = '0';
                    setTimeout(() => loader.classList.add('hidden'), 200);
                }
            }

            // Intercept form submissions
            document.addEventListener('submit', function (e) {
                const form = e.target;

                // POST form submissions (adding data, updating, deleting, logging out)
                if (form.method.toLowerCase() === 'post') {
                    if (form.checkValidity && !form.checkValidity()) {
                        return;
                    }
                    showGlobalLoader();
                    return;
                }

                // GET form submissions (searching/filtering)
                if (form.method.toLowerCase() !== 'get') return;

                e.preventDefault();
                const actionUrl = new URL(form.action || window.location.href);
                const formData = new FormData(form);
                const searchParams = new URLSearchParams(formData);

                // Build final query string URL
                const finalUrl = actionUrl.origin + actionUrl.pathname + '?' + searchParams.toString();
                loadPage(finalUrl);
            });

            // Handle back/forward history navigation
            window.addEventListener('popstate', function () {
                loadPage(window.location.href, false);
            });

            // Ensure loader is hidden initially
            hideGlobalLoader();
        })();
    </script>

    <!-- Global Full-Screen Loader Overlay -->
    <div id="global-loader"
        class="fixed inset-0 bg-gray-950/60 backdrop-blur-sm flex flex-col items-center justify-center z-[9999] transition-opacity duration-300 hidden"
        style="opacity: 0;">
        <div
            class="rounded-2xl bg-white dark:bg-gray-900 border border-gray-100 dark:border-gray-800 p-6 shadow-2xl flex flex-col items-center gap-4 max-w-xs text-center">
            <div class="relative flex h-16 w-16 items-center justify-center">
                <div
                    class="animate-spin absolute h-full w-full rounded-full border-4 border-gray-100 dark:border-gray-800 border-t-indigo-650 dark:border-t-indigo-400">
                </div>
                <svg class="h-6 w-6 text-indigo-650 dark:text-indigo-400 animate-pulse" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                </svg>
            </div>
            <div>
                <h3 class="text-sm font-bold text-gray-900 dark:text-white">Memproses Permintaan</h3>
                <p class="text-[11px] text-gray-500 dark:text-gray-400 mt-1">Sistem sedang memproses data Anda. Mohon
                    tunggu sebentar...</p>
            </div>
        </div>
    </div>

    <!-- Flatpickr JS & Global Initialization -->
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/id.js"></script>
    <script>
        function initFlatpickr() {
            flatpickr('input[type="date"]', {
                dateFormat: "Y-m-d",
                altInput: true,
                altFormat: "d/m/Y",
                locale: "id",
                allowInput: true
            });
        }
        document.addEventListener("DOMContentLoaded", initFlatpickr);
        window.addEventListener("page-loaded", initFlatpickr);
    </script>

    @stack('scripts')
</body>

</html>