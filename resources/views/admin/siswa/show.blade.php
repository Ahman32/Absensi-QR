<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Detail Siswa') }}: {{ $siswa->nama }}</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-4 rounded-md bg-green-50 p-4 text-sm text-green-700 ring-1 ring-green-200">{{ session('success') }}</div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 mb-6">
                <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                    <div><dt class="text-gray-500">NIS</dt><dd class="font-medium text-gray-900">{{ $siswa->nis }}</dd></div>
                    <div><dt class="text-gray-500">Nama</dt><dd class="font-medium text-gray-900">{{ $siswa->nama }}</dd></div>
                    <div><dt class="text-gray-500">Kelas</dt><dd class="font-medium text-gray-900">{{ $siswa->kelas?->nama }}</dd></div>
                    <div><dt class="text-gray-500">No. HP Orang Tua</dt><dd class="font-medium text-gray-900">{{ $siswa->no_hp_orang_tua ?? '-' }}</dd></div>
                </dl>
                <div class="mt-6">
                    <a href="{{ route('admin.siswa.edit', $siswa) }}" class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700">Edit</a>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Riwayat Absensi</h3>
                    <table class="min-w-full divide-y divide-gray-200 text-sm">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left font-medium text-gray-500">Kelas</th>
                                <th class="px-4 py-3 text-left font-medium text-gray-500">Mapel</th>
                                <th class="px-4 py-3 text-left font-medium text-gray-500">Status</th>
                                <th class="px-4 py-3 text-left font-medium text-gray-500">Waktu</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse ($records as $record)
                                <tr>
                                    <td class="px-4 py-3">{{ $record->session?->kelas?->nama }}</td>
                                    <td class="px-4 py-3">{{ $record->session?->mataPelajaran?->nama ?? '-' }}</td>
                                    <td class="px-4 py-3">
                                        <span class="inline-flex rounded-full bg-{{ $record->status == 'hadir' ? 'green' : ($record->status == 'izin' ? 'blue' : 'red') }}-100 px-2 py-0.5 text-xs font-medium text-{{ $record->status == 'hadir' ? 'green' : ($record->status == 'izin' ? 'blue' : 'red') }}-700">
                                            {{ strtoupper($record->status) }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3">{{ $record->scanned_at?->format('d-m-Y H:i') }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="px-4 py-4 text-center text-gray-500">Belum ada catatan absensi.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
