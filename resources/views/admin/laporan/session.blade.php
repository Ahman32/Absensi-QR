<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Laporan Sesi') }} #{{ $session->id }} - {{ $session->kelas->nama }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-4 rounded-md bg-green-50 p-4 text-sm text-green-700 ring-1 ring-green-200">{{ session('success') }}</div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 mb-6">
                <dl class="grid grid-cols-1 sm:grid-cols-4 gap-4 text-sm">
                    <div><dt class="text-gray-500">Kelas</dt><dd class="font-medium text-gray-900">{{ $session->kelas->nama }}</dd></div>
                    <div><dt class="text-gray-500">Mapel</dt><dd class="font-medium text-gray-900">{{ $session->mataPelajaran->nama ?? '-' }}</dd></div>
                    <div><dt class="text-gray-500">Guru</dt><dd class="font-medium text-gray-900">{{ $session->teacher->name }}</dd></div>
                    <div><dt class="text-gray-500">Total Hadir</dt><dd class="font-medium text-gray-900">{{ $session->attendanceRecords->count() }}</dd></div>
                </dl>

                <div class="mt-6 flex flex-wrap gap-3">
                    <a href="{{ route('admin.laporan.export-pdf', ['session_id' => $session->id]) }}"
                       class="inline-flex items-center rounded-md bg-red-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-red-700">⬇ Export PDF</a>
                    <a href="{{ route('admin.laporan.export-csv', ['session_id' => $session->id]) }}"
                       class="inline-flex items-center rounded-md bg-gray-800 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-gray-900">⬇ Export CSV</a>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Daftar Absensi</h3>
                    <table class="min-w-full divide-y divide-gray-200 text-sm">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left font-medium text-gray-500">NIS</th>
                                <th class="px-4 py-3 text-left font-medium text-gray-500">Nama</th>
                                <th class="px-4 py-3 text-left font-medium text-gray-500">Status</th>
                                <th class="px-4 py-3 text-left font-medium text-gray-500">Waktu</th>
                                <th class="px-4 py-3 text-left font-medium text-gray-500">WA Link</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse ($session->attendanceRecords as $record)
                                <tr>
                                    <td class="px-4 py-3">{{ $record->siswa?->nis }}</td>
                                    <td class="px-4 py-3 font-medium text-gray-900">{{ $record->siswa?->nama }}</td>
                                    <td class="px-4 py-3">{{ strtoupper($record->status) }}</td>
                                    <td class="px-4 py-3">{{ $record->scanned_at?->format('d-m-Y H:i:s') }}</td>
                                    <td class="px-4 py-3">
                                        @if ($record->wa_link)
                                            <a href="{{ $record->wa_link }}" target="_blank" rel="noopener"
                                               class="inline-flex items-center rounded-md bg-green-600 px-3 py-1 text-xs font-semibold text-white hover:bg-green-700">
                                                WhatsApp
                                            </a>
                                        @else
                                            <span class="text-gray-400">-</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="px-4 py-4 text-center text-gray-500">Belum ada siswa yang absen.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
