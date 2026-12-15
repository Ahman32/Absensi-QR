<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-2xl font-extrabold tracking-tight text-transparent bg-gradient-to-r from-indigo-600 via-violet-600 to-fuchsia-500 bg-clip-text">
                Halo, {{ auth()->user()->name }}! 👋
            </h2>
            <p class="mt-1 text-sm text-gray-500">Kelas {{ $siswa->kelas->nama }} — semangat belajarnya! 🚀</p>
        </div>
    </x-slot>

    <div class="space-y-6">
        <!-- Stat cards -->
        <div class="grid grid-cols-1 gap-6 sm:grid-cols-3">
            @php
                $cards = [
                    ['label' => 'Total Kehadiran', 'value' => $stats['total_hadir'], 'icon' => 'M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z', 'grad' => 'from-green-500 to-emerald-600'],
                    ['label' => 'Absensi Bulan Ini', 'value' => $stats['bulan_ini'], 'icon' => 'M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5', 'grad' => 'from-indigo-500 to-violet-600'],
                ];
            @endphp
            @foreach ($cards as $card)
                <div class="glass-card p-6 transition hover:-translate-y-1 hover:shadow-xl hover:shadow-indigo-500/10">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-500">{{ $card['label'] }}</p>
                            <p class="mt-2 bg-gradient-to-r {{ $card['grad'] }} bg-clip-text text-4xl font-extrabold text-transparent">
                                {{ $card['value'] }}
                            </p>
                        </div>
                        <div class="inline-flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br {{ $card['grad'] }} shadow-lg">
                            <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="{{ $card['icon'] }}" />
                            </svg>
                        </div>
                    </div>
                </div>
            @endforeach

            <!-- Card 3: Terakhir -->
            <div class="glass-card p-6 transition hover:-translate-y-1 hover:shadow-xl hover:shadow-fuchsia-500/10">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-500">Absensi Terakhir</p>
                        @if ($stats['terakhir'])
                            <p class="mt-2 text-lg font-bold text-gray-900 capitalize">{{ $stats['terakhir']->status }}</p>
                            <p class="mt-1 text-xs text-gray-400">
                                {{ $stats['terakhir']->session?->kelas?->nama }}
                                · {{ $stats['terakhir']->scanned_at?->format('d-m-Y H:i') }}
                            </p>
                        @else
                            <p class="mt-2 text-lg font-bold text-gray-400">Belum ada</p>
                            <p class="mt-1 text-xs text-gray-400">Yuk mulai scan!</p>
                        @endif
                    </div>
                    <div class="inline-flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-fuchsia-500 to-pink-600 shadow-lg">
                        <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- CTA strip -->
        <div class="flex flex-col items-start gap-3 sm:flex-row sm:items-center">
            <a href="{{ route('siswa.scan') }}" class="btn-gradient px-6 py-3 text-base">
                📷 Scan QR Absensi
            </a>
            <a href="{{ route('siswa.riwayat') }}" class="secondary-glass-btn px-6 py-3 text-base">
                📋 Riwayat Absensi
            </a>
        </div>

        <!-- Recent records -->
        <div class="glass-card overflow-hidden">
            <div class="flex items-center justify-between border-b border-white/60 px-6 py-5">
                <h3 class="text-lg font-bold text-gray-900">Absensi Terbaru</h3>
                <a href="{{ route('siswa.riwayat') }}" class="text-sm font-semibold text-indigo-600 hover:underline">Lihat semua →</a>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200/70 text-sm">
                    <thead class="bg-white/40">
                        <tr>
                            <th class="px-6 py-3 text-left font-semibold text-gray-500">Kelas</th>
                            <th class="px-6 py-3 text-left font-semibold text-gray-500">Mapel</th>
                            <th class="px-6 py-3 text-left font-semibold text-gray-500">Status</th>
                            <th class="px-6 py-3 text-left font-semibold text-gray-500">Waktu</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200/70 bg-white/30">
                        @forelse ($recent as $record)
                            <tr class="transition hover:bg-white/60">
                                <td class="px-6 py-3 font-medium text-gray-800">{{ $record->session?->kelas?->nama }}</td>
                                <td class="px-6 py-3">{{ $record->session?->mataPelajaran?->nama ?? '-' }}</td>
                                <td class="px-6 py-3">
                                    <span class="glass-chip bg-green-100/80 text-green-700">
                                        <span class="me-1 inline-block h-1.5 w-1.5 rounded-full bg-green-500"></span>
                                        {{ strtoupper($record->status) }}
                                    </span>
                                </td>
                                <td class="px-6 py-3 text-gray-500">{{ $record->scanned_at?->format('d-m-Y H:i') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-10 text-center">
                                    <div class="text-4xl">🪄</div>
                                    <p class="mt-2 text-sm text-gray-500">Belum ada absensi. Coba scan QR dari gurumu yuk!</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>