<div class="space-y-6">
    <div>
        <label for="nama" class="block text-sm font-medium text-gray-700">Nama Mata Pelajaran</label>
        <input type="text" name="nama" id="nama" value="{{ old('nama', $mapel->nama ?? '') }}"
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
        @error('nama') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="kelas_id" class="block text-sm font-medium text-gray-700">Kelas</label>
        <select name="kelas_id" id="kelas_id"
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
            @foreach ($kelasList as $kelas)
                <option value="{{ $kelas->id }}" @selected(old('kelas_id', $mapel->kelas_id ?? '') == $kelas->id)>
                    {{ $kelas->nama }}
                </option>
            @endforeach
        </select>
        @error('kelas_id') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="guru_id" class="block text-sm font-medium text-gray-700">Guru Pengampu</label>
        <select name="guru_id" id="guru_id"
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
            <option value="">-- Pilih Guru --</option>
            @foreach ($guruList as $guru)
                <option value="{{ $guru->id }}" @selected(old('guru_id', $mapel->guru_id ?? '') == $guru->id)>
                    {{ $guru->name }}
                </option>
            @endforeach
        </select>
    </div>
</div>
