<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-2xl font-extrabold tracking-tight text-transparent bg-gradient-to-r from-indigo-600 via-violet-600 to-fuchsia-500 bg-clip-text">
                Dashboard Orang Tua 💜
            </h2>
            <p class="mt-1 text-sm text-gray-500">Pantau kehadiran ananda dari mana saja</p>
        </div>
    </x-slot>

    <div class="space-y-6">
        <!-- Profil Ananda -->
        <div class="glass-card flex flex-col gap-4 p-6 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex items-center gap-4">
                <div class="inline-flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-indigo-500 to-fuchsia-600 text-xl font-extrabold text-white shadow-lg shadow-indigo-500/30">
                    {{ strtoupper(substr($siswa->nama, 0, 1)) }}
                </div>
                <div>
                    <h3 class="text-lg font-extrabold text-gray-900">{{ $siswa->nama }}</h3>
                    <p class="text-sm text-gray-500">Kelas {{ $siswa->kelas?->nama }} · NIS {{ $siswa->nis }}</p>
                </div>
            </div>
            <a href="{{ route('ortu.riwayat') }}" class="btn-gradient">
                📋 Lihat Riwayat Absensi Anak
            </a>
        </div>

        <!-- Stat cards -->
        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
            @php
                $cards = [
                    ['label' => 'Total Kehadiran', 'value' => $stats['total_hadir'], 'icon' => 'M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z', 'grad' => 'from-green-500 to-emerald-600'],
                    ['label' => 'Kehadiran Bulan Ini', 'value' => $stats['bulan_ini'], 'icon' => 'M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5', 'grad' => 'from-fuchsia-500 to-pink-600'],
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
        </div>

        <!-- Recent records -->
        <div class="glass-card overflow-hidden">
            <div class="flex items-center justify-between border-b border-white/60 px-6 py-5">
                <h3 class="text-lg font-bold text-gray-900">Absensi Terbaru Ananda</h3>
                <a href="{{ route('ortu.riwayat') }}" class="text-sm font-semibold text-indigo-600 hover:underline">Lihat semua →</a>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200/70 text-sm">
                    <thead class="bg-white/40">
                        <tr>
                            <th class="px-6 py-3 text-left font-semibold text-gray-500">Kelas</th>
                            <th class="px-6 py-3 text-left font-semibold text-gray-500">Mapel</th>
                            <th class="px-6 py-3 text-left font-semibold text-gray-500">Status</th>
                            <th class="px-6 py-3 text-left font-semibold text-gray-500">Waktu</th>
                            <th class="px-6 py-3 text-left font-semibold text-gray-500">WhatsApp</th>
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
                                <td class="px-6 py-3">
                                    @if ($record->wa_link)
                                        <a href="{{ $record->wa_link }}" target="_blank" rel="noopener"
                                           class="inline-flex items-center gap-1.5 rounded-xl bg-gradient-to-r from-green-500 to-emerald-600 px-3 py-1.5 text-xs font-bold text-white shadow-md shadow-green-500/30 transition hover:brightness-110">
                                            <svg class="h-3.5 w-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413Z"/></svg>
                                            Kirim WA
                                        </a>
                                    @else
                                        <span class="text-gray-400">-</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-10 text-center">
                                    <div class="text-4xl">🏡</div>
                                    <p class="mt-2 text-sm text-gray-500">Belum ada absensi tercatat.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>