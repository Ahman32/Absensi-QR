<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-2xl font-extrabold tracking-tight text-transparent bg-gradient-to-r from-indigo-600 via-violet-600 to-fuchsia-500 bg-clip-text">
                Dashboard Guru 👨‍🏫
            </h2>
            <p class="mt-1 text-sm text-gray-500">Ringkasan absensi sekolah hari ini</p>
        </div>
    </x-slot>

    <div class="space-y-6">
        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
            @php
                $cards = [
                    ['label' => 'Total Kelas', 'value' => $stats['kelas'], 'icon' => 'M3.75 6.75a2.25 2.25 0 0 1 2.25-2.25h8.5a2.25 2.25 0 0 1 2.25 2.25v10.5a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25v-10.5Zm9.75 0H15a2.25 2.25 0 0 1 2.25 2.25v10.5A2.25 2.25 0 0 1 15 19.5H13.5M5.25 9h6m-6 3h6m-6 3h3', 'grad' => 'from-indigo-500 to-violet-600'],
                    ['label' => 'Total Siswa', 'value' => $stats['siswa'], 'icon' => 'M18 18.72a9.094 9.094 0 0 0 3.741-.479 3 3 0 0 0-4.682-2.72m.94 3.198.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0 1 12 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 0 1 6 18.719m12 0a5.971 5.971 0 0 0-.941-3.197m0 0A5.995 5.995 0 0 0 12 12.75a5.995 5.995 0 0 0-5.058 2.772m0 0a3 3 0 0 0-4.681 2.72 8.986 8.986 0 0 0 3.74.477m.94-3.197a5.971 5.971 0 0 0-.94 3.197M15 6.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm6 3a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Zm-13.5 0a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Z', 'grad' => 'from-violet-500 to-fuchsia-600'],
                    ['label' => 'Sesi Hari Ini', 'value' => $stats['sesi_hari_ini'], 'icon' => 'M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z', 'grad' => 'from-fuchsia-500 to-pink-600'],
                    ['label' => 'Absensi Hari Ini', 'value' => $stats['absensi_hari_ini'], 'icon' => 'M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z', 'grad' => 'from-pink-500 to-rose-600'],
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

        <!-- Quick actions -->
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('admin.sesi.create') }}" class="btn-gradient">
                <svg class="mr-2 h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
                Buat Sesi Absensi
            </a>
            <a href="{{ route('admin.siswa.create') }}" class="secondary-glass-btn">
                + Tambah Siswa
            </a>
            <a href="{{ route('admin.kelas.create') }}" class="secondary-glass-btn">
                + Tambah Kelas
            </a>
        </div>

        <!-- Recent sessions -->
        <div class="glass-card overflow-hidden">
            <div class="flex items-center justify-between border-b border-white/60 px-6 py-5">
                <h3 class="text-lg font-bold text-gray-900">Sesi Absensi Terbaru</h3>
                <a href="{{ route('admin.sesi.index') }}" class="text-sm font-semibold text-indigo-600 hover:text-indigo-700 hover:underline">Lihat semua →</a>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200/70 text-sm">
                    <thead class="bg-white/40">
                        <tr>
                            <th class="px-6 py-3 text-left font-semibold text-gray-500">Kelas</th>
                            <th class="px-6 py-3 text-left font-semibold text-gray-500">Mata Pelajaran</th>
                            <th class="px-6 py-3 text-left font-semibold text-gray-500">Guru</th>
                            <th class="px-6 py-3 text-left font-semibold text-gray-500">Dibuat</th>
                            <th class="px-6 py-3 text-left font-semibold text-gray-500">Expired</th>
                            <th class="px-6 py-3 text-left font-semibold text-gray-500">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200/70 bg-white/30">
                        @forelse ($recentSessions as $session)
                            <tr class="transition hover:bg-white/60">
                                <td class="px-6 py-3 font-medium text-gray-800">{{ $session->kelas?->nama }}</td>
                                <td class="px-6 py-3">{{ $session->mataPelajaran?->nama ?? '-' }}</td>
                                <td class="px-6 py-3">{{ $session->teacher?->name }}</td>
                                <td class="px-6 py-3 text-gray-500">{{ $session->created_at->format('d M H:i') }}</td>
                                <td class="px-6 py-3 text-gray-500">{{ $session->expires_at->format('d M H:i') }}</td>
                                <td class="px-6 py-3">
                                    @if ($session->is_active && ! $session->isExpired())
                                        <span class="glass-chip bg-green-100/80 text-green-700">
                                            <span class="me-1 inline-block h-1.5 w-1.5 rounded-full bg-green-500"></span>
                                            Aktif
                                        </span>
                                    @else
                                        <span class="glass-chip bg-gray-100/80 text-gray-500">
                                            <span class="me-1 inline-block h-1.5 w-1.5 rounded-full bg-gray-400"></span>
                                            Tutup / Expired
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-10 text-center">
                                    <div class="text-4xl">📭</div>
                                    <p class="mt-2 text-sm text-gray-500">Belum ada sesi absensi.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>