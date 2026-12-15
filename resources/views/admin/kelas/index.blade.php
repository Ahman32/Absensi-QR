<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Manajemen Kelas') }}</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-4 rounded-md bg-green-50 p-4 text-sm text-green-700 ring-1 ring-green-200">{{ session('success') }}</div>
            @endif

            <div class="mb-4 flex justify-end">
                <a href="{{ route('admin.kelas.create') }}" class="inline-flex items-center rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700">
                    + Tambah Kelas
                </a>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <table class="min-w-full divide-y divide-gray-200 text-sm">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left font-medium text-gray-500">Nama Kelas</th>
                                <th class="px-4 py-3 text-left font-medium text-gray-500">Tahun Ajaran</th>
                                <th class="px-4 py-3 text-left font-medium text-gray-500">Wali Kelas</th>
                                <th class="px-4 py-3 text-left font-medium text-gray-500">Jumlah Siswa</th>
                                <th class="px-4 py-3 text-right font-medium text-gray-500">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse ($kelasList as $k)
                                <tr>
                                    <td class="px-4 py-3 font-medium text-gray-900">{{ $k->nama }}</td>
                                    <td class="px-4 py-3">{{ $k->tahun_ajaran ?? '-' }}</td>
                                    <td class="px-4 py-3">{{ $k->waliKelas?->name ?? '-' }}</td>
                                    <td class="px-4 py-3">{{ $k->siswa_count }}</td>
                                    <td class="px-4 py-3 text-right whitespace-nowrap">
                                        <a href="{{ route('admin.kelas.edit', $k) }}" class="text-indigo-600 hover:text-indigo-900">Edit</a>
                                        <form method="POST" action="{{ route('admin.kelas.destroy', $k) }}" class="inline" onsubmit="return confirm('Yakin hapus kelas ini?');">
                                            @csrf @method('DELETE')
                                            <button class="ml-3 text-red-600 hover:text-red-900">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="px-4 py-4 text-center text-gray-500">Belum ada kelas.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
