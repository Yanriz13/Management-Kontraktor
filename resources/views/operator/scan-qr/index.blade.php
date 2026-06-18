@extends('layouts.app')

@section('title', 'Scan QR Perakitan')

@section('breadcrumb')
<li class="inline-flex items-center">
    <svg class="h-6 w-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/></svg>
    <a href="{{ route('operator.assembly.index') }}" class="ml-1 text-sm font-medium text-gray-700 hover:text-indigo-600 dark:text-gray-400 dark:hover:text-white md:ml-2">Assembly</a>
</li>
<li class="inline-flex items-center">
    <svg class="h-6 w-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/></svg>
    <span class="ml-1 text-sm font-medium text-gray-500 dark:text-gray-400 md:ml-2">Scan QR</span>
</li>
@endsection

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-bold tracking-tight text-gray-900 dark:text-white">Scan QR Code Perakitan</h1>
        <p class="text-sm text-gray-500 dark:text-gray-400">Pindai kode QR fisik pada lembar kerja AWO untuk melacak dan mengerjakan assembly di lapangan.</p>
    </div>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        <!-- Scanner Simulator -->
        <div class="lg:col-span-2 space-y-6">
            <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-800 dark:bg-gray-900">
                <h3 class="text-sm font-bold text-gray-950 dark:text-white mb-4">Simulasi Kamera Pemindai (Viewfinder)</h3>
                
                <!-- Camera Viewfinder box -->
                <div class="relative w-full aspect-video rounded-xl border-2 border-dashed border-indigo-300 dark:border-indigo-850 bg-slate-950 flex flex-col items-center justify-center overflow-hidden shadow-inner group">
                    
                    <!-- Scanner Laser Animation -->
                    <div class="absolute inset-x-0 h-0.5 bg-red-500 shadow-md shadow-red-500 top-1/2 animate-bounce z-10"></div>
                    
                    <!-- Viewfinder Corners decoration -->
                    <div class="absolute top-4 left-4 h-6 w-6 border-t-4 border-l-4 border-indigo-500 rounded-tl"></div>
                    <div class="absolute top-4 right-4 h-6 w-6 border-t-4 border-r-4 border-indigo-500 rounded-tr"></div>
                    <div class="absolute bottom-4 left-4 h-6 w-6 border-b-4 border-l-4 border-indigo-500 rounded-bl"></div>
                    <div class="absolute bottom-4 right-4 h-6 w-6 border-b-4 border-r-4 border-indigo-500 rounded-br"></div>
                    
                    <!-- Content inside viewfinder -->
                    <div class="text-center p-4 z-20 space-y-2">
                        <svg class="h-16 w-16 text-indigo-400 mx-auto animate-pulse" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4v1m0 11v1m5-6h-1m-11 0H3m15.364-6.364l-.707.707M6.343 17.657l-.707.707m0-12.728l.707.707m11.314 11.314l.707-.707M12 5a7 7 0 100 14 7 7 0 000-14z"/>
                        </svg>
                        <p class="text-xs font-semibold text-gray-300">Arahkan kamera ke QR Code atau masukkan kode UUID secara manual di bawah.</p>
                    </div>
                </div>

                <!-- Input form -->
                <form id="qr-scan-form" class="mt-6 space-y-4">
                    @csrf
                    <div>
                        <label for="qr_code" class="block text-xs font-semibold text-gray-700 dark:text-gray-300">Masukkan Manual/Scan Output UUID QR Code</label>
                        <div class="mt-1.5 flex gap-2">
                            <div class="relative flex-1 rounded-xl shadow-sm">
                                <input type="text" name="qr_code" id="qr_code" required placeholder="Masukkan UUID QR (Contoh: 1a2b3c4d-...)"
                                    class="block w-full rounded-xl border-gray-300 bg-gray-50 dark:bg-gray-850 dark:border-gray-700 text-gray-900 dark:text-white px-4 py-2.5 text-sm focus:border-indigo-500 focus:ring-indigo-500 font-mono text-xs">
                            </div>
                            <button type="submit" class="rounded-xl bg-indigo-600 px-6 py-2.5 text-sm font-semibold text-white shadow hover:bg-indigo-500 transition">
                                Scan
                            </button>
                        </div>
                    </div>
                </form>

                <!-- Dynamic AJAX results container -->
                <div id="scan-result-container" class="hidden mt-6 pt-6 border-t border-gray-100 dark:border-gray-800">
                    <div class="rounded-xl p-4 bg-emerald-50 border border-emerald-250 dark:bg-emerald-950/20 dark:border-emerald-800 space-y-3">
                        <div class="flex items-center gap-2 text-emerald-800 dark:text-emerald-300">
                            <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                            <span class="text-sm font-bold">QR Code Valid & Ditemukan!</span>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-xs text-gray-700 dark:text-gray-300 pt-2 border-t border-emerald-200/50">
                            <p><strong>No. AWO:</strong> <span id="res-doc-num" class="font-mono"></span></p>
                            <p><strong>BOM Unit:</strong> <span id="res-bom-name"></span></p>
                            <p><strong>Kuantitas Rencana:</strong> <span id="res-planned-qty"></span></p>
                            <p><strong>Tanggal Rencana:</strong> <span id="res-date"></span></p>
                            <p><strong>Status Perakitan:</strong> <span id="res-status" class="uppercase font-semibold"></span></p>
                        </div>
                        <a id="res-link" href="#" class="mt-3 w-full flex justify-center items-center rounded-lg bg-emerald-600 px-4 py-2 text-xs font-semibold text-white shadow hover:bg-emerald-500 transition">
                            Buka Lembar Kerja Perakitan
                        </a>
                    </div>
                </div>

                <!-- AJAX error container -->
                <div id="scan-error-container" class="hidden mt-6 pt-6 border-t border-gray-100 dark:border-gray-800">
                    <div class="rounded-xl p-4 bg-red-50 border border-red-200 dark:bg-red-950/20 dark:border-red-800 flex items-center gap-3 text-red-800 dark:text-red-300 text-sm font-semibold">
                        <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm-1-5a1 1 0 012 0v1a1 1 0 01-2 0v-1zm0-4a1 1 0 012 0V7a1 1 0 01-2 0v2z" clip-rule="evenodd"/></svg>
                        <span id="error-message">QR Code tidak valid atau tidak terdaftar.</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- QR Helper List Sidebar -->
        <div class="space-y-6">
            <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-800 dark:bg-gray-900">
                <h3 class="text-sm font-bold text-gray-900 dark:text-white mb-3">AWO Terbaru (Klik untuk Simulasi Pindai)</h3>
                <p class="text-xs text-gray-450 mb-4">Gunakan pintasan di bawah untuk menguji pemindai secara instan tanpa mengetik.</p>
                
                <div class="space-y-2.5">
                    @forelse($dummyQrs as $dq)
                    <button type="button" onclick="fillAndScan('{{ $dq->qr_code }}')" 
                        class="w-full text-left p-3 rounded-xl border border-gray-100 hover:border-indigo-300 bg-gray-50 hover:bg-indigo-50/20 dark:border-gray-800 dark:bg-gray-950 dark:hover:border-indigo-900 transition flex flex-col gap-1">
                        <div class="flex items-center justify-between w-full">
                            <span class="text-xs font-mono font-bold text-gray-900 dark:text-white">{{ $dq->document_number }}</span>
                            <span class="text-[9px] px-1.5 py-0.5 rounded border border-gray-250 capitalize font-medium">{{ $dq->status }}</span>
                        </div>
                        <span class="text-[9px] font-mono text-gray-400 truncate w-full block">{{ $dq->qr_code }}</span>
                    </button>
                    @empty
                    <p class="text-xs text-gray-400 text-center py-4">Belum ada AWO di database untuk disimulasikan.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function fillAndScan(code) {
    const input = document.getElementById('qr_code');
    input.value = code;
    
    // Trigger form submit
    const event = new Event('submit', { cancelable: true });
    document.getElementById('qr_scan-form').dispatchEvent(event);
}

document.getElementById('qr-scan-form').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const qrCode = document.getElementById('qr_code').value;
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    
    // Hide previous results
    document.getElementById('scan-result-container').classList.add('hidden');
    document.getElementById('scan-error-container').classList.add('hidden');
    
    fetch('{{ route("operator.scan-qr.scan") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken
        },
        body: JSON.stringify({ qr_code: qrCode })
    })
    .then(response => response.json().then(data => ({ status: response.status, body: data })))
    .then(res => {
        if (res.status === 200 && res.body.success) {
            const data = res.body.data;
            document.getElementById('res-doc-num').innerText = data.document_number;
            document.getElementById('res-bom-name').innerText = data.bom_name;
            document.getElementById('res-planned-qty').innerText = data.planned_quantity;
            document.getElementById('res-date').innerText = data.planned_date;
            document.getElementById('res-status').innerText = data.status;
            document.getElementById('res-link').setAttribute('href', data.url);
            
            document.getElementById('scan-result-container').classList.remove('hidden');
        } else {
            document.getElementById('error-message').innerText = res.body.message || 'QR Code tidak valid atau tidak terdaftar.';
            document.getElementById('scan-error-container').classList.remove('hidden');
        }
    })
    .catch(err => {
        console.error(err);
        document.getElementById('error-message').innerText = 'Koneksi ke server bermasalah.';
        document.getElementById('scan-error-container').classList.remove('hidden');
    });
});
</script>
@endpush
@endsection
