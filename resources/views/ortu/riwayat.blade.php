<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Riwayat Absensi Anak') }}</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 mb-6">
                <p class="text-sm text-gray-600">
                    Ananda: <strong>{{ $ortu->siswa->nama }}</strong> · Kelas {{ $ortu->siswa->kelas?->nama }}
                </p>
                <p class="mt-1 text-xs text-gray-400">Klik tombol WhatsApp untuk mengirim notifikasi absensi ke nomor Anda.</p>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <table class="min-w-full divide-y divide-gray-200 text-sm">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left font-medium text-gray-500">Kelas</th>
                                <th class="px-4 py-3 text-left font-medium text-gray-500">Mapel</th>
                                <th class="px-4 py-3 text-left font-medium text-gray-500">Status</th>
                                <th class="px-4 py-3 text-left font-medium text-gray-500">Waktu</th>
                                <th class="px-4 py-3 text-left font-medium text-gray-500">WhatsApp</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse ($records as $record)
                                <tr>
                                    <td class="px-4 py-3">{{ $record->session?->kelas?->nama }}</td>
                                    <td class="px-4 py-3">{{ $record->session?->mataPelajaran?->nama ?? '-' }}</td>
                                    <td class="px-4 py-3">
                                        <span class="inline-flex rounded-full bg-green-100 px-2 py-0.5 text-xs font-medium text-green-700">{{ strtoupper($record->status) }}</span>
                                    </td>
                                    <td class="px-4 py-3">{{ $record->scanned_at?->format('d-m-Y H:i') }}</td>
                                    <td class="px-4 py-3">
                                        @if ($record->wa_link)
                                            <a href="{{ $record->wa_link }}" target="_blank" rel="noopener"
                                               class="inline-flex items-center rounded-md bg-green-600 px-3 py-1 text-xs font-semibold text-white hover:bg-green-700">
                                                Kirim WA
                                            </a>
                                        @else
                                            <span class="text-gray-400">-</span>
                                        @endif
                                    </td>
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
