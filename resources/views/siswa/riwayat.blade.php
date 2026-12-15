<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Riwayat Absensi') }}</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <table class="min-w-full divide-y divide-gray-200 text-sm">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left font-medium text-gray-500">Kelas</th>
                                <th class="px-4 py-3 text-left font-medium text-gray-500">Mapel</th>
                                <th class="px-4 py-3 text-left font-medium text-gray-500">Guru</th>
                                <th class="px-4 py-3 text-left font-medium text-gray-500">Status</th>
                                <th class="px-4 py-3 text-left font-medium text-gray-500">Waktu</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse ($records as $record)
                                <tr>
                                    <td class="px-4 py-3">{{ $record->session?->kelas?->nama }}</td>
                                    <td class="px-4 py-3">{{ $record->session?->mataPelajaran?->nama ?? '-' }}</td>
                                    <td class="px-4 py-3">{{ $record->session?->teacher?->name ?? '-' }}</td>
                                    <td class="px-4 py-3">
                                        @php
                                            $color = $record->status == 'hadir' ? 'green' : ($record->status == 'izin' ? 'blue' : ($record->status == 'sakit' ? 'amber' : 'red'));
                                        @endphp
                                        <span class="inline-flex rounded-full bg-{{ $color }}-100 px-2 py-0.5 text-xs font-medium text-{{ $color }}-700">
                                            {{ strtoupper($record->status) }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3">{{ $record->scanned_at?->format('d-m-Y H:i') }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="px-4 py-4 text-center text-gray-500">Belum ada riwayat absensi.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                    <div class="mt-4">{{ $records->links() }}</div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
