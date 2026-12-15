<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Sesi Absensi') }} #{{ $session->id }} - {{ $session->kelas->nama }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- QR Code + countdown -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-8 text-center">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-semibold text-gray-900">QR Code Absensi</h3>
                        <span id="session-status" class="inline-flex items-center gap-2 rounded-full bg-green-100 px-3 py-1 text-xs font-medium text-green-700">
                            <span class="relative flex h-2 w-2">
                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-2 w-2 bg-green-500"></span>
                            </span>
                            AKTIF
                        </span>
                    </div>

                    <div class="mx-auto w-64 h-64 flex items-center justify-center bg-white p-3 border border-gray-200 rounded-lg">
                        {!! $svg !!}
                    </div>

                    <p class="mt-4 text-sm text-gray-500">
                        Mapel:
                        <strong>{{ $session->mataPelajaran->nama ?? 'Umum' }}</strong>
                        · Guru: {{ $session->teacher->name }}
                    </p>

                    <div class="mt-4">
                        <p class="text-sm text-gray-500">Sisa Waktu</p>
                        <p id="countdown" class="text-4xl font-bold text-indigo-600 tabular-nums">--:--</p>
                    </div>

                    <div class="mt-6 flex flex-wrap justify-center gap-3">
                        <a href="{{ url('/scan/'.$session->qr_token) }}" target="_blank"
                           class="rounded-md bg-gray-800 px-4 py-2 text-sm font-semibold text-white hover:bg-gray-900">Buka Halaman Scan</a>
                        @if ($session->is_active)
                            <form method="POST" action="{{ route('admin.sesi.close', $session) }}" onsubmit="return confirm('Tutup sesi ini sekarang?');">
                                @csrf
                                <button type="submit" class="rounded-md bg-amber-500 px-4 py-2 text-sm font-semibold text-white hover:bg-amber-600">Tutup Sesi</button>
                            </form>
                        @endif
                    </div>
                </div>

                <!-- Live scanned list -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-lg font-semibold text-gray-900">Siswa yang Sudah Absen</h3>
                            <span class="rounded-full bg-indigo-100 px-3 py-1 text-xs font-bold text-indigo-700" id="attended-count">
                                {{ $session->attendanceRecords->count() }}
                            </span>
                        </div>

                        <div class="mb-4">
                            <a href="{{ route('admin.laporan.session', $session) }}" class="text-sm font-medium text-indigo-600 hover:text-indigo-900">
                                Lihat Laporan Lengkap →
                            </a>
                        </div>

                        <ul id="attended-list" class="divide-y divide-gray-200 max-h-96 overflow-y-auto">
                            @foreach ($session->attendanceRecords as $record)
                                <li class="py-3 flex items-center justify-between">
                                    <div>
                                        <p class="font-medium text-gray-900">{{ $record->siswa->nama }}</p>
                                        <p class="text-xs text-gray-500">{{ $record->siswa->nis }}</p>
                                    </div>
                                    <span class="text-xs text-gray-400">{{ $record->scanned_at?->format('H:i:s') }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        const sessionId = {{ $session->id }};
        const statusUrl = '{{ route('admin.sesi.status', $session) }}';
        const countdownEl = document.getElementById('countdown');
        const sessionStatus = document.getElementById('session-status');
        const attendedCountEl = document.getElementById('attended-count');
        const attendedListEl = document.getElementById('attended-list');

        let expiresAt = null;

        function pad(n) {
            return String(n).padStart(2, '0');
        }

        function updateCountdown() {
            if (!expiresAt) return;
            const diff = expiresAt - Date.now();
            if (diff <= 0) {
                countdownEl.textContent = '00:00';
                setInactive('EXPIRED');
                return;
            }
            const totalSec = Math.floor(diff / 1000);
            const m = Math.floor(totalSec / 60);
            const s = totalSec % 60;
            countdownEl.textContent = pad(m) + ':' + pad(s);
        }

        function setInactive(label) {
            sessionStatus.innerHTML = label;
            sessionStatus.className = 'inline-flex items-center rounded-full bg-gray-100 px-3 py-1 text-xs font-medium text-gray-600';
        }

        function renderList(data) {
            if (attendedCountEl) attendedCountEl.textContent = data.attended_count;
            if (attendedListEl && Array.isArray(data.attended)) {
                if (data.attended.length === 0) {
                    attendedListEl.innerHTML = '<li class="py-4 text-center text-gray-400">Belum ada siswa absen.</li>';
                    return;
                }
                attendedListEl.innerHTML = data.attended.map(a => `
                    <li class="py-3 flex items-center justify-between">
                        <div>
                            <p class="font-medium text-gray-900">${a.nama}</p>
                            <p class="text-xs text-gray-500">${a.nis}</p>
                        </div>
                        <span class="text-xs text-gray-400">${a.scanned_at}</span>
                    </li>
                `).join('');
            }
        }

        async function refreshStatus() {
            try {
                const res = await fetch(statusUrl, { headers: { 'Accept': 'application/json' } });
                const data = await res.json();
                expiresAt = new Date(data.expires_at).getTime();
                if (!data.is_active || data.is_expired) {
                    setInactive('TUTUP');
                    countdownEl.textContent = '00:00';
                }
                renderList(data);
                updateCountdown();
            } catch (e) {
                // silently ignore transient errors
            }
        }

        refreshStatus();
        setInterval(updateCountdown, 1000);
        setInterval(refreshStatus, 5000);
    </script>
    @endpush
</x-app-layout>
