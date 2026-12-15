<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Scan QR Absensi') }}</h2>
    </x-slot>

    @push('scripts')
        @vite('resources/js/scan.js')
    @endpush

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-1">Pindai QR Code</h3>
                <p class="text-sm text-gray-500 mb-6">Arahkan kamera ke QR code yang ditampilkan oleh guru Anda.</p>

                <div class="text-center mb-4">
                    <button id="start-scan" type="button"
                        class="inline-flex items-center rounded-md bg-indigo-600 px-5 py-3 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700">
                        📷 Mulai Scan
                    </button>
                </div>

                <div id="qr-reader" class="mx-auto max-w-md"></div>

                <div id="scan-result" class="hidden mt-6"></div>

                <hr class="my-6 border-gray-200">

                <!-- Manual token fallback -->
                <h4 class="text-sm font-semibold text-gray-700 mb-2">Tidak punya kamera? Masukkan kode manual</h4>
                <form id="manual-token-form" class="flex gap-2">
                    @csrf
                    <input type="text" name="token" id="manual-token" value="{{ $token ?? '' }}"
                        placeholder="Tempel / ketik kode QR"
                        class="flex-1 rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    <button type="submit" class="rounded-md bg-gray-800 px-4 py-2 text-sm font-semibold text-white hover:bg-gray-900">Absen</button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
