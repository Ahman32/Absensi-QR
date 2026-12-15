<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Buat Sesi Absensi') }}</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form method="POST" action="{{ route('admin.sesi.store') }}">
                    @csrf

                    <div>
                        <label for="kelas_id" class="block text-sm font-medium text-gray-700">Kelas</label>
                        <select name="kelas_id" id="kelas_id"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            @foreach ($kelasList as $kelas)
                                <option value="{{ $kelas->id }}">{{ $kelas->nama }}</option>
                            @endforeach
                        </select>
                        @error('kelas_id') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="mt-5">
                        <label for="mata_pelajaran_id" class="block text-sm font-medium text-gray-700">Mata Pelajaran</label>
                        <select name="mata_pelajaran_id" id="mata_pelajaran_id"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="">-- Umum / Semua Mapel --</option>
                            @foreach ($kelasList->flatMap->mataPelajaran as $mapel)
                                <option value="{{ $mapel->id }}">{{ $mapel->kelas->nama }} - {{ $mapel->nama }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mt-5">
                        <label for="ttl" class="block text-sm font-medium text-gray-700">Masa Berlaku QR</label>
                        <select name="ttl" id="ttl"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="5">5 menit</option>
                            <option value="10">10 menit</option>
                            <option value="15" selected>15 menit</option>
                            <option value="30">30 menit</option>
                            <option value="60">60 menit</option>
                        </select>
                    </div>

                    <div class="mt-6 flex gap-3">
                        <button type="submit" class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700">
                            Generate QR Code
                        </button>
                        <a href="{{ route('admin.sesi.index') }}" class="rounded-md bg-gray-200 px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-300">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
