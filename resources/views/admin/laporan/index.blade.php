<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Laporan Absensi') }}</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Filter form -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 mb-6">
                <form method="GET" action="{{ route('admin.laporan.index') }}" class="grid grid-cols-1 sm:grid-cols-3 lg:grid-cols-6 gap-4">
                    <div>
                        <label class="block text-xs font-medium text-gray-500">Kelas</label>
                        <select name="kelas_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm text-sm">
                            <option value="">Semua</option>
                            @foreach ($kelasList as $k)
                                <option value="{{ $k->id }}" @selected(request('kelas_id') == $k->id)>{{ $k->nama }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-500">Mapel</label>
                        <select name="mata_pelajaran_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm text-sm">
                            <option value="">Semua</option>
                            @foreach ($mapelList as $m)
                                <option value="{{ $m->id }}" @selected(request('mata_pelajaran_id') == $m->id)>{{ $m->nama }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-500">Siswa</label>
                        <select name="siswa_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm text-sm">
                            <option value="">Semua</option>
                            @foreach ($siswaList as $s)
                                <option value="{{ $s->id }}" @selected(request('siswa_id') == $s->id)>{{ $s->nama }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-500">Status</label>
                        <select name="status" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm text-sm">
                            <option value="">Semua</option>
                            @foreach (['hadir', 'izin', 'sakit', 'alpa'] as $st)
                                <option value="{{ $st }}" @selected(request('status') == $st)>{{ strtoupper($st) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-500">Dari tanggal</label>
                        <input type="date" name="date_from" value="{{ request('date_from') }}"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-500">Sampai tanggal</label>
                        <input type="date" name="date_to" value="{{ request('date_to') }}"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm text-sm">
                    </div>
                    <div class="sm:col-span-3 lg:col-span-6 flex gap-2">
                        <button type="submit" class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700">Filter</button>
                        <a href="{{ route('admin.laporan.index') }}" class="rounded-md bg-gray-200 px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-300">Reset</a>
                    </div>
                </form>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <table class="min-w-full divide-y divide-gray-200 text-sm">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left font-medium text-gray-500">NIS</th>
                                <th class="px-4 py-3 text-left font-medium text-gray-500">Nama</th>
                                <th class="px-4 py-3 text-left font-medium text-gray-500">Kelas</th>
                                <th class="px-4 py-3 text-left font-medium text-gray-500">Mapel</th>
                                <th class="px-4 py-3 text-left font-medium text-gray-500">Status</th>
                                <th class="px-4 py-3 text-left font-medium text-gray-500">Waktu</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse ($records as $record)
                                <tr>
                                    <td class="px-4 py-3">{{ $record->siswa?->nis }}</td>
                                    <td class="px-4 py-3 font-medium text-gray-900">{{ $record->siswa?->nama }}</td>
                                    <td class="px-4 py-3">{{ $record->session?->kelas?->nama }}</td>
                                    <td class="px-4 py-3">{{ $record->session?->mataPelajaran?->nama ?? '-' }}</td>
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
                                <tr><td colspan="6" class="px-4 py-4 text-center text-gray-500">Tidak ada data yang cocok.</td></tr>
                            @endforelse
                        </tbody>
                    </table>

                    <div class="mt-4">
                        {{ $records->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
