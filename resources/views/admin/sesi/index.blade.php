<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Sesi Absensi') }}</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-4 rounded-md bg-green-50 p-4 text-sm text-green-700 ring-1 ring-green-200">{{ session('success') }}</div>
            @endif

            <div class="mb-4 flex justify-end">
                <a href="{{ route('admin.sesi.create') }}" class="inline-flex items-center rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700">
                    + Buat Sesi
                </a>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <table class="min-w-full divide-y divide-gray-200 text-sm">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left font-medium text-gray-500">ID</th>
                                <th class="px-4 py-3 text-left font-medium text-gray-500">Kelas</th>
                                <th class="px-4 py-3 text-left font-medium text-gray-500">Mapel</th>
                                <th class="px-4 py-3 text-left font-medium text-gray-500">Dibuat</th>
                                <th class="px-4 py-3 text-left font-medium text-gray-500">Expires</th>
                                <th class="px-4 py-3 text-left font-medium text-gray-500">Hadir</th>
                                <th class="px-4 py-3 text-left font-medium text-gray-500">Status</th>
                                <th class="px-4 py-3 text-right font-medium text-gray-500">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse ($sessions as $session)
                                <tr>
                                    <td class="px-4 py-3">#{{ $session->id }}</td>
                                    <td class="px-4 py-3">{{ $session->kelas?->nama }}</td>
                                    <td class="px-4 py-3">{{ $session->mataPelajaran?->nama ?? '-' }}</td>
                                    <td class="px-4 py-3">{{ $session->created_at->format('d-m H:i') }}</td>
                                    <td class="px-4 py-3">{{ $session->expires_at->format('d-m H:i') }}</td>
                                    <td class="px-4 py-3">{{ $session->attendance_records_count }}</td>
                                    <td class="px-4 py-3">
                                        @if ($session->is_active && ! $session->isExpired())
                                            <span class="inline-flex rounded-full bg-green-100 px-2 py-0.5 text-xs font-medium text-green-700">Aktif</span>
                                        @else
                                            <span class="inline-flex rounded-full bg-gray-100 px-2 py-0.5 text-xs font-medium text-gray-600">Tutup</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-right whitespace-nowrap space-x-3">
                                        <a href="{{ route('admin.sesi.show', $session) }}" class="text-blue-600 hover:text-blue-900">QR</a>
                                        <a href="{{ route('admin.laporan.session', $session) }}" class="text-indigo-600 hover:text-indigo-900">Laporan</a>
                                        @if ($session->is_active)
                                            <form method="POST" action="{{ route('admin.sesi.close', $session) }}" class="inline" onsubmit="return confirm('Tutup sesi ini?');">
                                                @csrf
                                                <button class="text-amber-600 hover:text-amber-900">Tutup</button>
                                            </form>
                                        @endif
                                        <form method="POST" action="{{ route('admin.sesi.destroy', $session) }}" class="inline" onsubmit="return confirm('Hapus sesi ini?');">
                                            @csrf @method('DELETE')
                                            <button class="text-red-600 hover:text-red-900">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="8" class="px-4 py-4 text-center text-gray-500">Belum ada sesi absensi.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
