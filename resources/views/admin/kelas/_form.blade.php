<div class="space-y-6">
    <div>
        <label for="nama" class="block text-sm font-medium text-gray-700">Nama Kelas</label>
        <input type="text" name="nama" id="nama" value="{{ old('nama', $kelas->nama ?? '') }}"
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
        @error('nama') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="tahun_ajaran" class="block text-sm font-medium text-gray-700">Tahun Ajaran</label>
        <input type="text" name="tahun_ajaran" id="tahun_ajaran" value="{{ old('tahun_ajaran', $kelas->tahun_ajaran ?? '') }}"
            placeholder="cth: 2026/2027"
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
    </div>

    <div>
        <label for="wali_kelas_id" class="block text-sm font-medium text-gray-700">Wali Kelas</label>
        <select name="wali_kelas_id" id="wali_kelas_id"
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
            <option value="">-- Pilih Guru --</option>
            @foreach ($guruList as $guru)
                <option value="{{ $guru->id }}" @selected(old('wali_kelas_id', $kelas->wali_kelas_id ?? '') == $guru->id)>
                    {{ $guru->name }}
                </option>
            @endforeach
        </select>
    </div>
</div>
